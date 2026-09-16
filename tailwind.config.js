module.exports = {
  content: [
    './*.php',
    './template-parts/**/*.php',
    './template-pages/**/*.php',
    './inc/**/*.php',
    './js/**/*.js',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', '-apple-system', 'sans-serif'],
        serif: ['Newsreader', 'Georgia', 'serif'],
      },
      colors: {
        desktop: '#0c0c0d',
        window: '#f6f6f6',
        sidebar: '#ececef',
        preview: '#fafafa',
        statusbar: '#f0f0f0',
        subhead: '#f5f5f7',
        recessed: '#fcfcfc',
        'dock-dark': '#1a1a1a',
        highlight: '#ffeb3b',
        banner: '#fffbe6',
        traffic: {
          close: '#ff5f57',
          min: '#ffbd2e',
          max: '#28c940',
        },
      },
      backgroundImage: {
        wallpaper:
          'radial-gradient(120% 80% at 20% 10%, #ff8a5b 0%, #ff5a60 25%, #8a5cff 55%, #4a9eff 85%)',
      },
      maxWidth: {
        window: '1280px',
        content: '640px',
        page: '680px',
      },
      width: {
        sidebar: '250px',
        preview: '310px',
      },
      height: {
        chrome: '52px',
        statusbar: '24px',
        row: '64px',
        'row-compact': '56px',
        'row-search': '72px',
        window: '860px',
        'window-tall': '900px',
        'window-short': '760px',
      },
      borderRadius: {
        window: '12px',
        dock: '18px',
        tile: '11px',
        icon: '8px',
        'icon-sm': '7px',
        bubble: '14px',
        'bubble-tip': '4px',
        form: '16px',
        field: '8px',
        textarea: '10px',
        hero: '22px',
      },
      boxShadow: {
        window: '0 24px 80px rgba(0,0,0,.35), 0 0 0 1px rgba(0,0,0,.1)',
        dock: '0 12px 40px rgba(0,0,0,.25)',
      },
      backdropBlur: {
        glass: '24px',
        wallpaper: '120px',
      },
      backdropSaturate: {
        glass: '180%',
      },
    },
  },
  plugins: [
    require('@tailwindcss/typography'),
  ],
};
