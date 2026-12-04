const THEMES = new Set(['white', 'blue', 'maroon-light', 'red', 'indigo', 'orange', 'green']);
const UNIVERS_CANONICAL = new Set([
  'editorial-dark',
  'swiss-minimal-light',
  'saas-tech-modern',
  'warm-atelier-light',
  'dev',
  'premium',
  'family',
  'atelier-black',
]);
const UNIVERS_ALIASES = {
  'swiss-light': 'swiss-minimal-light',
  tech: 'saas-tech-modern',
  'saas-atelier-light': 'warm-atelier-light',
  /** Direction docs / site framework (ex. astral-php.dev) */
  'astral-dev': 'dev',
  /** Parchment storybook (Family brief) */
  'storybook-parchment': 'family',
  /** Studio minimal gold / noir */
  'atelier-noir': 'atelier-black',
};
const MODES = new Set(['light', 'dark', 'system']);
const CANVAS = new Set(['brand', 'pale']);
/** Univers à identité forte — pas de canvas pale */
const CANVAS_PALE_BLOCKED = new Set(['family', 'atelier-black', 'editorial-dark', 'dev']);
const CANVAS_PALE_UNIVERS = new Set([
  'swiss-minimal-light',
  'saas-tech-modern',
  'warm-atelier-light',
  'premium',
]);

function rootElement() {
  return typeof document !== 'undefined' ? document.documentElement : null;
}

function resolvedMode(mode) {
  if (mode !== 'system') return mode;
  return typeof window !== 'undefined' && window.matchMedia?.('(prefers-color-scheme: dark)').matches
    ? 'dark'
    : 'light';
}

function resolveUnivers(name) {
  return UNIVERS_ALIASES[name] ?? name;
}

export const theme = {
  names: [...THEMES],
  universNames: [...UNIVERS_CANONICAL],
  universAliases: { ...UNIVERS_ALIASES },
  modes: [...MODES],
  canvasNames: [...CANVAS],
  set(name) {
    if (!THEMES.has(name)) throw new TypeError(`Unknown Nova theme: ${name}`);
    const root = rootElement();
    if (root) root.dataset.novaTheme = name;
  },
  get() { return rootElement()?.dataset.novaTheme ?? null; },
  clear() {
    const root = rootElement();
    if (root) delete root.dataset.novaTheme;
  },
  /** v1.5 — univers sectoriel (data-nova-univers), alias acceptés */
  setUnivers(name) {
    const canonical = resolveUnivers(name);
    if (!UNIVERS_CANONICAL.has(canonical)) throw new TypeError(`Unknown Nova univers: ${name}`);
    const root = rootElement();
    if (root) root.dataset.novaUnivers = canonical;
  },
  getUnivers() { return rootElement()?.dataset.novaUnivers ?? null; },
  clearUnivers() {
    const root = rootElement();
    if (root) delete root.dataset.novaUnivers;
  },
  /** Univers « premium » = typo seule ; les couleurs viennent de data-nova-theme */
  isPaletteUnivers(name = this.getUnivers()) {
    return resolveUnivers(name ?? '') === 'premium';
  },
  /**
   * Canvas pale — toute couleur Premium (7) + palettes apps + swiss/tech/atelier.
   * Exclus : family, atelier-black, editorial-dark, dev.
   */
  supportsCanvasPale(universName = this.getUnivers(), themeName = this.get()) {
    const u = resolveUnivers(universName ?? '') || null;
    if (u && CANVAS_PALE_BLOCKED.has(u)) return false;
    /* Premium × n’importe quelle palette couleur */
    if (u === 'premium') return true;
    if (themeName && THEMES.has(themeName) && (!u || CANVAS_PALE_UNIVERS.has(u))) return true;
    if (!u && themeName && THEMES.has(themeName)) return true;
    if (u && CANVAS_PALE_UNIVERS.has(u)) return true;
    return false;
  },
  setCanvas(name) {
    if (!CANVAS.has(name)) throw new TypeError(`Unknown Nova canvas: ${name}`);
    const root = rootElement();
    if (!root) return;
    if (name === 'brand') {
      delete root.dataset.novaCanvas;
      return;
    }
    if (!this.supportsCanvasPale()) {
      delete root.dataset.novaCanvas;
      return;
    }
    /* Pale = surfaces light only — forcer le mode clair pour que le CSS s’applique */
    if (name === 'pale' && this.getMode() === 'dark') {
      this.setMode('light');
    }
    root.dataset.novaCanvas = name;
  },
  getCanvas() {
    return rootElement()?.dataset.novaCanvas ?? 'brand';
  },
  clearCanvas() {
    const root = rootElement();
    if (root) delete root.dataset.novaCanvas;
  },
  setMode(mode) {
    if (!MODES.has(mode)) throw new TypeError(`Unknown Nova mode: ${mode}`);
    const root = rootElement();
    if (!root) return;
    /* Atelier Black = dark only */
    const u = this.getUnivers();
    if ((u === 'atelier-black' || u === 'atelier-noir') && mode !== 'dark') {
      mode = 'dark';
    }
    if (mode === 'system') {
      root.dataset.novaMode = resolvedMode('system');
      root.dataset.novaModePreference = 'system';
    } else {
      root.dataset.novaMode = mode;
      delete root.dataset.novaModePreference;
    }
  },
  getMode() { return rootElement()?.dataset.novaMode ?? 'light'; },
  getModePreference() { return rootElement()?.dataset.novaModePreference ?? this.getMode(); },
};
