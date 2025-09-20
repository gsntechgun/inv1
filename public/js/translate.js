class Translator {
  /**
   * @param {string} targetLang - bahasa target, contoh "en"
   * @param {string} rootSelector - selector root yang akan diterjemahkan, contoh "body"
   * @param {string} noTranslateAttr - atribut yang jika ada pada elemen akan di-skip, contoh "no-translate"
   */
  constructor(targetLang = 'en', rootSelector = 'body', noTranslateAttr = 'no-translate') {
    this.sourceLang = 'auto'; // otomatis deteksi bahasa sumber
    this.targetLang = targetLang;
    this.rootSelector = rootSelector;
    this.noTranslateAttr = noTranslateAttr;

    // Simpan original text di WeakMap biar gak numpuk di DOM node
    this.originalTextMap = new WeakMap();

    // Tag yang isinya tidak akan diterjemahkan (whitelist)
    this.noTranslateTags = new Set([
      'CODE',
      'PRE',
      'SCRIPT',
      'STYLE',
      'NOSCRIPT',
      'TEXTAREA',
      'TABLE',   // Tambahan: tag table dan isinya tidak diterjemahkan
    ]);

    this.init();
  }

  /**
   * Dapatkan semua text node kecuali yang berada dalam subtree elemen yang punya atribut noTranslateAttr
   * atau berada dalam tag yang di-whitelist (tidak diterjemahkan)
   * @param {Node} node 
   * @returns {Text[]}
   */
  getTextNodes(node) {
    let textNodes = [];

    if (
      node.nodeType === Node.ELEMENT_NODE &&
      (
        node.hasAttribute(this.noTranslateAttr) ||
        this.noTranslateTags.has(node.tagName)
      )
    ) {
      // Skip seluruh subtree
      return textNodes;
    }

    if (node.nodeType === Node.TEXT_NODE && node.nodeValue.trim() !== '') {
      textNodes.push(node);
    } else {
      node.childNodes.forEach(child => {
        textNodes = textNodes.concat(this.getTextNodes(child));
      });
    }
    return textNodes;
  }

  /**
   * Restore text asli dari text nodes
   * @param {Node[]} textNodes 
   */
  restoreOriginalTexts(textNodes) {
    textNodes.forEach(node => {
      if (this.originalTextMap.has(node)) {
        node.nodeValue = this.originalTextMap.get(node);
      }
    });
  }

  /**
   * Translate teks via Google Translate API client=gtx
   * @param {string} text 
   * @param {string} sl 
   * @param {string} tl 
   * @returns {Promise<string>}
   */
  async translateText(text, sl, tl) {
    if (!text.trim()) return text;
    const url = new URL('https://translate.googleapis.com/translate_a/single');
    url.searchParams.append('client', 'gtx');
    url.searchParams.append('sl', sl);
    url.searchParams.append('tl', tl);
    url.searchParams.append('dt', 't');
    url.searchParams.append('q', text);

    try {
      const res = await fetch(url);
      if (!res.ok) throw new Error('API error');
      const data = await res.json();
      if (data && data[0] && data[0][0] && data[0][0][0]) {
        return data[0][0][0];
      }
      return text;
    } catch (e) {
      console.error('Translate API error:', e);
      return text;
    }
  }

  /**
   * Dapatkan semua elemen yang punya atribut yang ingin diterjemahkan
   * @param {string[]} attributes - daftar atribut, misal ['title', 'alt', 'placeholder']
   * @param {Element} rootEl
   * @returns {Array<{el: Element, attr: string, originalText: string}>}
   */
  getElementsWithAttributes(attributes, rootEl) {
    const results = [];
    attributes.forEach(attr => {
      const selector = attributes.map(a => `[${a}]`).join(',');
      const elements = rootEl.querySelectorAll(selector);
      elements.forEach(el => {
        if (el.hasAttribute(attr)) {
          const noTranslate = el.hasAttribute(this.noTranslateAttr);
          if (
            !noTranslate &&
            !this.noTranslateTags.has(el.tagName)
          ) {
            results.push({
              el,
              attr,
              originalText: el.getAttribute(attr)
            });
          }
        }
      });
    });
    return results;
  }

  /**
   * Translate semua text node dalam root element
   * @param {string} sl 
   * @param {string} tl 
   */
  async translateRoot(sl, tl) {
    if (tl === sl) {
      // restore original texts
      const root = document.querySelector(this.rootSelector);
      if (!root) return;
      const textNodes = this.getTextNodes(root);
      this.restoreOriginalTexts(textNodes);
      return;
    }

    const root = document.querySelector(this.rootSelector);
    if (!root) return;

    const textNodes = this.getTextNodes(root);
    if (textNodes.length === 0) return;

    // Simpan original text kalau belum disimpan
    textNodes.forEach(node => {
      if (!this.originalTextMap.has(node)) {
        this.originalTextMap.set(node, node.nodeValue);
      }
    });

    const attributesToTranslate = ['alt', 'placeholder', 'aria-label'];
    const attrList = this.getElementsWithAttributes(attributesToTranslate, root);

    // Simpan original atribut jika belum ada
    attrList.forEach(({ el, attr, originalText }) => {
      if (!this.originalTextMap.has(el)) {
        this.originalTextMap.set(el, {});
      }
      const mapForEl = this.originalTextMap.get(el);
      if (!mapForEl[attr]) {
        mapForEl[attr] = originalText;
      }
    });

    // Terjemahkan atribut secara paralel
    await Promise.all(attrList.map(async ({ el, attr }) => {
      const originalText = this.originalTextMap.get(el)[attr];
      const translated = await this.translateText(originalText, sl, tl);
      el.setAttribute(attr, translated);
    }));

    try {
      // Terjemahkan semua text node secara paralel
      const translations = await Promise.all(
        textNodes.map(node => this.translateText(this.originalTextMap.get(node), sl, tl))
      );

      // Ganti text node dengan hasil terjemahan
      translations.forEach((translated, i) => {
        textNodes[i].nodeValue = translated;
      });
    } catch (e) {
      console.error('Translate error:', e);
    }
  }

  /**
   * Translate title, kecuali ada atribut no-translate
   * @param {string} sl 
   * @param {string} tl 
   */
  async translateTitle(sl, tl) {
    const titleEl = document.querySelector('head > title');
    if (!titleEl) return;

    if (titleEl.hasAttribute(this.noTranslateAttr)) {
      // skip translate title
      return;
    }

    if (!this.originalTextMap.has(titleEl)) {
      this.originalTextMap.set(titleEl, titleEl.textContent);
    }

    if (tl === sl) {
      titleEl.textContent = this.originalTextMap.get(titleEl);
      return;
    }

    try {
      const translated = await this.translateText(this.originalTextMap.get(titleEl), sl, tl);
      titleEl.textContent = translated;
    } catch (e) {
      console.error('Translate title error:', e);
    }
  }

  /**
   * Jalankan translate halaman (root + title)
   * @param {string} sl 
   * @param {string} tl 
   */
  async translatePage(sl, tl) {
    await this.translateRoot(sl, tl);
    await this.translateTitle(sl, tl);
  }

  async init() {
    // Gunakan 'auto' untuk sourceLang agar Google detect bahasa otomatis
    this.sourceLang = 'auto';

    // Translate halaman setelah load
    window.addEventListener('load', async () => {
      if (this.targetLang !== this.sourceLang) {
        await this.translatePage(this.sourceLang, this.targetLang);
      }
    });
  }
}