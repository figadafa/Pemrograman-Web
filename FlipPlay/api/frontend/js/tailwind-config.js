globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        primary: '#D62828', 'on-primary': '#FFFFFF',
        secondary: '#F7B538', 'on-secondary': '#000000',
        destructive: '#1D3C8C', 'on-destructive': '#FFFFFF',
        background: '#F5F1E8', 'on-background': '#000000',
        surface: '#FFFFFF', 'on-surface': '#000000',
        'surface-variant': '#E6E2D9', 'on-surface-variant': '#000000',
        border: '#000000',
        'bauhaus-red': '#D62828',
        'bauhaus-yellow': '#F7B538',
        'bauhaus-blue': '#1D3C8C',
      },
      borderRadius: { none: '0px', DEFAULT: '0px', full: '9999px' },
      spacing: {
        'gutter-xs': '4px', 'gutter-sm': '8px', 'gutter-md': '16px',
        'gutter-lg': '24px', 'gutter-xl': '32px', section: '48px', 'page-margin': '24px',
      },
      fontFamily: {
        display: ['"Archivo"', 'sans-serif'],
        headline: ['"Archivo"', 'sans-serif'],
        title: ['"Archivo"', 'sans-serif'],
        body: ['"Commissioner"', 'sans-serif'],
        label: ['"Archivo"', 'sans-serif'],
        mono: ['"Source Code Pro"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['48px', { lineHeight: '52px', letterSpacing: '-0.5px', fontWeight: '800' }],
        'display-lg-mobile': ['32px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '800' }],
        'headline-lg': ['32px', { lineHeight: '38px', fontWeight: '700' }],
        'headline-md': ['24px', { lineHeight: '30px', fontWeight: '700' }],
        'title-lg': ['20px', { lineHeight: '26px', fontWeight: '700' }],
        'body-lg': ['16px', { lineHeight: '24px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '20px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.5px', fontWeight: '700' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.75px', fontWeight: '700' }],
        'mono-sm': ['13px', { lineHeight: '18px', fontWeight: '600' }],
      },
      transitionDuration: { 'state-change': '100ms', 'pulse-load': '600ms' },
    },
  },
};
