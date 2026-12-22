// Five Server configuration for Hesten's Learning
// Docs: https://github.com/yandeu/five-server#fiveserverconfigjs

module.exports = {
  // Root directory to serve
  root: './',

  // Entry point to open in the browser
  open: 'index.php',

  // Server host and port
  host: 'localhost',
  port: 5500,

  // Path to PHP executable (update to C:\\xampp1\\php\\php.exe if using xampp1)
  php: 'C:\\xampp\\php\\php.exe',

  // Live reload & UI enhancements
  highlight: true,
  injectBody: true,
  navigate: true,

  // Ignore non-web directories to prevent unnecessary reloads
  ignore: [
    /\.git/,
    /\.vscode/,
    /\.agents/,
    /\.gemini/,
    /scratch/,
    /updates\/docs/,
  ],
};
