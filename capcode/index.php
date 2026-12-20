<?php
declare(strict_types=1);

$sampleCode = <<<'CODE'
function greet(name) {
  const hour = new Date().getHours();
  const mood = hour < 12 ? "morning" : "day";

  return `Good ${mood}, ${name}!`;
}

console.log(greet("CSCMU!"));
CODE;
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CapCode - Code Image Studio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-tomorrow.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-markup.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-css.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-clike.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-javascript.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-php.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-python.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-java.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-sql.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-json.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-haskell.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js" defer></script>
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js" defer></script>
  <style>
    :root {
      --page-bg: #101218;
      --panel: #171a22;
      --panel-soft: #20242e;
      --line: #303642;
      --text: #f4f7fb;
      --muted: #a4adbb;
      --accent: #28d6b3;
      --accent-2: #ffcf5a;
      --danger: #ff5b7a;
      --radius: 8px;
      --mono: "JetBrains Mono", Consolas, Monaco, monospace;
      --sans: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100vh;
      background:
        radial-gradient(circle at 20% 0%, rgba(40, 214, 179, .18), transparent 28rem),
        linear-gradient(135deg, #101218 0%, #191d26 54%, #12151c 100%);
      color: var(--text);
      font-family: var(--sans);
    }

    button, input, select, textarea {
      font: inherit;
    }

    button {
      border: 0;
      cursor: pointer;
    }

    .app {
      display: grid;
      grid-template-columns: 320px minmax(0, 1fr);
      min-height: 100vh;
    }

    .sidebar {
      border-right: 1px solid rgba(255, 255, 255, .09);
      background: rgba(16, 18, 24, .92);
      backdrop-filter: blur(18px);
      padding: 18px;
      overflow-y: auto;
      max-height: 100vh;
    }

    .brand {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 18px;
    }

    .brand h1 {
      margin: 0;
      font-size: 22px;
      letter-spacing: 0;
    }

    .brand span {
      color: var(--muted);
      font-size: 12px;
    }

    .toolbar {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 8px;
      margin-bottom: 18px;
    }

    .icon-btn, .action-btn {
      min-height: 40px;
      border-radius: var(--radius);
      background: var(--panel-soft);
      color: var(--text);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      border: 1px solid rgba(255, 255, 255, .08);
      transition: transform .16s ease, border-color .16s ease, background .16s ease;
    }

    .icon-btn:hover, .action-btn:hover {
      transform: translateY(-1px);
      border-color: rgba(40, 214, 179, .55);
      background: #252b35;
    }

    .icon-btn svg, .action-btn svg {
      width: 18px;
      height: 18px;
    }

    .action-btn.primary {
      background: linear-gradient(135deg, var(--accent), #49a8ff);
      color: #061014;
      font-weight: 800;
      border-color: transparent;
    }

    .panel {
      border: 1px solid rgba(255, 255, 255, .08);
      border-radius: var(--radius);
      background: rgba(23, 26, 34, .86);
      margin-bottom: 12px;
      overflow: hidden;
    }

    .panel summary {
      list-style: none;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 13px 14px;
      cursor: pointer;
      font-weight: 800;
      font-size: 13px;
      color: #e9edf5;
    }

    .panel summary::-webkit-details-marker { display: none; }

    .panel summary svg {
      width: 16px;
      height: 16px;
      color: var(--muted);
      transition: transform .16s ease;
    }

    details[open] summary svg { transform: rotate(180deg); }

    .panel-body {
      padding: 0 14px 14px;
      display: grid;
      gap: 12px;
    }

    .control {
      display: grid;
      gap: 7px;
    }

    .control label, .toggle span {
      color: var(--muted);
      font-size: 12px;
      font-weight: 700;
    }

    .control input:not([type="range"]):not([type="color"]),
    .control select,
    .control textarea {
      width: 100%;
      border-radius: var(--radius);
      border: 1px solid rgba(255, 255, 255, .08);
      background: #11141b;
      color: var(--text);
      padding: 10px 11px;
      outline: 0;
    }

    .control input[type="color"] {
      width: 100%;
      height: 40px;
      padding: 4px;
      border: 1px solid rgba(255, 255, 255, .08);
      border-radius: var(--radius);
      background: #11141b;
    }

    .control input[type="range"] {
      width: 100%;
      accent-color: var(--accent);
    }

    .row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }

    .toggle {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      min-height: 36px;
    }

    .toggle input {
      width: 42px;
      height: 22px;
      appearance: none;
      border-radius: 99px;
      background: #343b47;
      position: relative;
      outline: 0;
      transition: background .16s ease;
    }

    .toggle input::after {
      content: "";
      width: 16px;
      height: 16px;
      border-radius: 50%;
      background: #ffffff;
      position: absolute;
      top: 3px;
      left: 3px;
      transition: transform .16s ease;
    }

    .toggle input:checked {
      background: var(--accent);
    }

    .toggle input:checked::after {
      transform: translateX(20px);
    }

    .swatches {
      display: grid;
      grid-template-columns: repeat(6, 1fr);
      gap: 8px;
    }

    .swatch {
      height: 28px;
      border-radius: 7px;
      border: 1px solid rgba(255, 255, 255, .18);
    }

    .workspace {
      min-width: 0;
      display: grid;
      grid-template-rows: auto minmax(0, 1fr);
    }

    .topbar {
      min-height: 66px;
      border-bottom: 1px solid rgba(255, 255, 255, .08);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      padding: 12px 22px;
      background: rgba(16, 18, 24, .52);
      backdrop-filter: blur(14px);
    }

    .topbar strong {
      font-size: 14px;
    }

    .topbar p {
      margin: 3px 0 0;
      color: var(--muted);
      font-size: 12px;
    }

    .export-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 9px;
      justify-content: flex-end;
    }

    .stage {
      overflow: auto;
      padding: 28px;
      display: grid;
      grid-template-columns: minmax(320px, 42%) minmax(420px, 1fr);
      gap: 24px;
      align-items: stretch;
    }

    .editor-shell {
      display: grid;
      grid-template-rows: auto minmax(0, 1fr);
      min-height: 620px;
      border: 1px solid rgba(255, 255, 255, .08);
      border-radius: var(--radius);
      background: rgba(17, 20, 27, .82);
      overflow: hidden;
    }

    .editor-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: 12px;
      border-bottom: 1px solid rgba(255, 255, 255, .08);
    }

    .file-drop {
      color: var(--muted);
      font-size: 12px;
      border: 1px dashed rgba(255, 255, 255, .16);
      border-radius: var(--radius);
      padding: 7px 9px;
    }

    #codeInput {
      resize: none;
      border: 0;
      outline: 0;
      background: #0c0f14;
      color: #eef4ff;
      padding: 18px;
      font-family: var(--mono);
      font-size: 14px;
      line-height: 1.65;
      tab-size: 2;
      min-height: 100%;
    }

    .canvas-zone {
      min-width: 0;
      display: grid;
      place-items: center;
      overflow: auto;
      border: 1px solid rgba(255, 255, 255, .07);
      border-radius: var(--radius);
      background:
        linear-gradient(45deg, rgba(255,255,255,.035) 25%, transparent 25%),
        linear-gradient(-45deg, rgba(255,255,255,.035) 25%, transparent 25%),
        linear-gradient(45deg, transparent 75%, rgba(255,255,255,.035) 75%),
        linear-gradient(-45deg, transparent 75%, rgba(255,255,255,.035) 75%);
      background-size: 24px 24px;
      background-position: 0 0, 0 12px, 12px -12px, -12px 0;
      padding: 18px;
    }

    #capture {
      width: var(--capture-width, 780px);
      min-width: 320px;
      padding: var(--outer-padding, 56px);
      background: var(--capture-bg, linear-gradient(135deg, #0ea5e9, #a855f7));
      display: grid;
      place-items: center;
      transform: scale(var(--preview-scale, 1));
      transform-origin: center;
      transition: width .16s ease, padding .16s ease, background .16s ease;
    }

    .code-window {
      width: 100%;
      overflow: hidden;
      border-radius: var(--window-radius, 8px);
      background: var(--window-bg, #1f2430);
      box-shadow: var(--window-shadow, 0 26px 80px rgba(0, 0, 0, .46));
      border: var(--window-border, 0 solid transparent);
    }

    .window-top {
      min-height: 42px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: 0 15px;
      background: color-mix(in srgb, var(--window-bg, #1f2430), #ffffff 6%);
      border-bottom: 1px solid rgba(255, 255, 255, .05);
    }

    .dots {
      display: flex;
      gap: 8px;
      flex: 0 0 auto;
    }

    .dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
    }

    .dot:nth-child(1) { background: #ff5f57; }
    .dot:nth-child(2) { background: #ffbd2e; }
    .dot:nth-child(3) { background: #28c840; }

    .window-title {
      color: rgba(255, 255, 255, .76);
      font-size: 13px;
      font-weight: 700;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
      text-align: center;
      flex: 1;
    }

    .window-spacer {
      width: 52px;
      flex: 0 0 auto;
    }

    .code-body {
      display: grid;
      grid-template-columns: auto minmax(0, 1fr);
      gap: 16px;
      padding: var(--code-padding, 24px);
    }

    .line-numbers {
      display: grid;
      gap: 0;
      color: rgba(255, 255, 255, .32);
      font-family: var(--mono);
      font-size: var(--font-size, 15px);
      line-height: var(--line-height, 1.7);
      text-align: right;
      user-select: none;
    }

    pre {
      margin: 0 !important;
      min-width: 0;
      overflow: visible !important;
      background: transparent !important;
      padding: 0 !important;
      text-shadow: none !important;
      white-space: var(--code-wrap, pre);
    }

    code {
      font-family: var(--mono) !important;
      font-size: var(--font-size, 15px) !important;
      line-height: var(--line-height, 1.7) !important;
      text-shadow: none !important;
      color: var(--code-text, #f8fafc) !important;
    }

    #previewCode .token.comment,
    #previewCode .token.prolog,
    #previewCode .token.doctype,
    #previewCode .token.cdata { color: #7f8ea3 !important; }
    #previewCode .token.punctuation { color: #c9d4e5 !important; }
    #previewCode .token.property,
    #previewCode .token.tag,
    #previewCode .token.constant,
    #previewCode .token.symbol,
    #previewCode .token.deleted { color: #ff7b8f !important; }
    #previewCode .token.boolean,
    #previewCode .token.number { color: #ffcf5a !important; }
    #previewCode .token.selector,
    #previewCode .token.attr-name,
    #previewCode .token.string,
    #previewCode .token.char,
    #previewCode .token.builtin,
    #previewCode .token.inserted { color: #78e0b6 !important; }
    #previewCode .token.operator,
    #previewCode .token.entity,
    #previewCode .token.url,
    #previewCode .language-css .token.string,
    #previewCode .style .token.string { color: #89ddff !important; }
    #previewCode .token.atrule,
    #previewCode .token.attr-value,
    #previewCode .token.keyword { color: #c792ea !important; }
    #previewCode .token.function,
    #previewCode .token.class-name { color: #82aaff !important; }
    #previewCode .token.variable { color: #f8fafc !important; }
    #previewCode .token.plain { color: var(--code-text, #f8fafc) !important; }

    .watermark {
      display: var(--watermark-display, block);
      color: rgba(255, 255, 255, .42);
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0;
      padding: 0 var(--code-padding, 24px) var(--code-padding, 24px);
      text-align: right;
    }

    .toast {
      position: fixed;
      left: 50%;
      bottom: 22px;
      transform: translateX(-50%) translateY(14px);
      opacity: 0;
      background: #f4f7fb;
      color: #0e1117;
      border-radius: var(--radius);
      padding: 10px 14px;
      font-weight: 800;
      box-shadow: 0 14px 38px rgba(0, 0, 0, .26);
      transition: opacity .18s ease, transform .18s ease;
      z-index: 10;
    }

    .toast.show {
      opacity: 1;
      transform: translateX(-50%) translateY(0);
    }

    .hidden-input {
      display: none;
    }

    @media (max-width: 1100px) {
      .app {
        grid-template-columns: 1fr;
      }

      .sidebar {
        max-height: none;
        border-right: 0;
        border-bottom: 1px solid rgba(255, 255, 255, .09);
      }

      .stage {
        grid-template-columns: 1fr;
      }

      .editor-shell {
        min-height: 420px;
      }
    }

    @media (max-width: 720px) {
      .topbar {
        align-items: flex-start;
        flex-direction: column;
      }

      .export-actions {
        justify-content: stretch;
        width: 100%;
      }

      .export-actions .action-btn {
        flex: 1 1 130px;
      }

      .stage {
        padding: 14px;
      }

      #capture {
        min-width: 280px;
      }

      .row {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <main class="app">
    <aside class="sidebar">
      <div class="brand">
        <div>
          <h1>CapCode</h1>
          <span>Code Image Studio</span>
        </div>
        <button class="icon-btn" id="randomBtn" title="Random style" aria-label="Random style"><i data-lucide="sparkles"></i></button>
      </div>

      <div class="toolbar" aria-label="Quick actions">
        <button class="icon-btn" id="importBtn" title="Import file" aria-label="Import file"><i data-lucide="folder-open"></i></button>
        <button class="icon-btn" id="copyCodeBtn" title="Copy code" aria-label="Copy code"><i data-lucide="copy"></i></button>
        <button class="icon-btn" id="savePresetBtn" title="Save preset" aria-label="Save preset"><i data-lucide="save"></i></button>
        <button class="icon-btn" id="resetBtn" title="Reset" aria-label="Reset"><i data-lucide="rotate-ccw"></i></button>
      </div>

      <details class="panel" open>
        <summary>Code <i data-lucide="chevron-down"></i></summary>
        <div class="panel-body">
          <div class="row">
            <div class="control">
              <label for="language">Language</label>
              <select id="language">
                <option value="javascript">JavaScript</option>
                <option value="php">PHP</option>
                <option value="markup">HTML</option>
                <option value="css">CSS</option>
                <option value="python">Python</option>
                <option value="java">Java</option>
                <option value="sql">SQL</option>
                <option value="json">JSON</option>
                <option value="haskell">Haskell</option>
              </select>
            </div>
            <div class="control">
              <label for="tabSize">Tab size</label>
              <select id="tabSize">
                <option>2</option>
                <option>4</option>
                <option>8</option>
              </select>
            </div>
          </div>
          <div class="control">
            <label for="windowTitle">Window title</label>
            <input id="windowTitle" value="hello.js" maxlength="40">
          </div>
          <div class="row">
            <label class="toggle"><span>Line numbers</span><input id="lineNumbers" type="checkbox" checked></label>
            <label class="toggle"><span>Wrap code</span><input id="wrapCode" type="checkbox"></label>
          </div>
        </div>
      </details>

      <details class="panel" open>
        <summary>Theme <i data-lucide="chevron-down"></i></summary>
        <div class="panel-body">
          <div class="control">
            <label for="theme">Preset</label>
            <select id="theme">
              <option value="night">Night Owl</option>
              <option value="matrix">Matrix</option>
              <option value="paper">Paper Light</option>
              <option value="synth">Synth Wave</option>
              <option value="terminal">Terminal</option>
              <option value="espresso">Espresso</option>
            </select>
          </div>
          <div class="swatches" id="themeSwatches" aria-label="Theme swatches"></div>
          <div class="row">
            <div class="control">
              <label for="windowColor">Window</label>
              <input id="windowColor" type="color" value="#1f2430">
            </div>
            <div class="control">
              <label for="textColor">Text</label>
              <input id="textColor" type="color" value="#f8fafc">
            </div>
          </div>
        </div>
      </details>

      <details class="panel" open>
        <summary>Background <i data-lucide="chevron-down"></i></summary>
        <div class="panel-body">
          <div class="control">
            <label for="backgroundMode">Mode</label>
            <select id="backgroundMode">
              <option value="gradient">Gradient</option>
              <option value="solid">Solid</option>
              <option value="transparent">Transparent</option>
            </select>
          </div>
          <div class="row">
            <div class="control">
              <label for="bgOne">Color 1</label>
              <input id="bgOne" type="color" value="#0ea5e9">
            </div>
            <div class="control">
              <label for="bgTwo">Color 2</label>
              <input id="bgTwo" type="color" value="#a855f7">
            </div>
          </div>
          <div class="control">
            <label for="gradientAngle">Angle <span id="gradientAngleValue">135</span></label>
            <input id="gradientAngle" type="range" min="0" max="360" value="135">
          </div>
        </div>
      </details>

      <details class="panel" open>
        <summary>Layout <i data-lucide="chevron-down"></i></summary>
        <div class="panel-body">
          <div class="control">
            <label for="captureWidth">Min width <span id="captureWidthValue">780</span></label>
            <input id="captureWidth" type="range" min="420" max="1400" value="780">
          </div>
          <div class="control">
            <label for="outerPadding">Outer padding <span id="outerPaddingValue">56</span></label>
            <input id="outerPadding" type="range" min="0" max="160" value="56">
          </div>
          <div class="control">
            <label for="codePadding">Code padding <span id="codePaddingValue">24</span></label>
            <input id="codePadding" type="range" min="8" max="72" value="24">
          </div>
          <div class="control">
            <label for="fontSize">Font size <span id="fontSizeValue">15</span></label>
            <input id="fontSize" type="range" min="10" max="28" value="15">
          </div>
          <div class="control">
            <label for="lineHeight">Line height <span id="lineHeightValue">1.7</span></label>
            <input id="lineHeight" type="range" min="1.1" max="2.4" value="1.7" step="0.1">
          </div>
          <div class="row">
            <label class="toggle"><span>Header</span><input id="showHeader" type="checkbox" checked></label>
            <label class="toggle"><span>Watermark</span><input id="watermark" type="checkbox" checked></label>
          </div>
          <div class="control">
            <label for="watermarkText">Watermark text</label>
            <input id="watermarkText" value="CSCMU45" maxlength="60">
          </div>
          <div class="row">
            <label class="toggle"><span>Shadow</span><input id="shadow" type="checkbox" checked></label>
            <label class="toggle"><span>Border</span><input id="border" type="checkbox"></label>
          </div>
        </div>
      </details>

      <details class="panel">
        <summary>Export <i data-lucide="chevron-down"></i></summary>
        <div class="panel-body">
          <div class="control">
            <label for="exportScale">Quality <span id="exportScaleValue">2</span>x</label>
            <input id="exportScale" type="range" min="1" max="4" value="2" step="1">
          </div>
          <div class="control">
            <label for="fileName">File name</label>
            <input id="fileName" value="capcode">
          </div>
        </div>
      </details>
    </aside>

    <section class="workspace">
      <header class="topbar">
        <div>
          <strong>Create and share beautiful images of your source code.</strong>
          <p>พิมพ์โค้ด, ลากไฟล์เข้ามา, ปรับสไตล์ แล้ว export เป็นรูปได้ทันที</p>
        </div>
        <div class="export-actions">
          <button class="action-btn" id="copyImageBtn"><i data-lucide="clipboard"></i>Copy image</button>
          <button class="action-btn" id="svgBtn"><i data-lucide="file-code-2"></i>SVG</button>
          <button class="action-btn" id="jpgBtn"><i data-lucide="image"></i>JPG</button>
          <button class="action-btn primary" id="pngBtn"><i data-lucide="download"></i>PNG</button>
        </div>
      </header>

      <div class="stage">
        <section class="editor-shell" id="dropZone">
          <div class="editor-head">
            <strong>Editor</strong>
            <span class="file-drop">Drop a file here</span>
          </div>
          <textarea id="codeInput" spellcheck="false" oninput="renderNow()" onkeyup="renderNow()" onpaste="setTimeout(renderNow, 0)" oncut="setTimeout(renderNow, 0)"><?php echo htmlspecialchars($sampleCode, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></textarea>
        </section>

        <section class="canvas-zone" aria-label="Preview">
          <div id="capture">
            <article class="code-window" id="codeWindow">
              <div class="window-top" id="windowTop">
                <div class="dots" aria-hidden="true"><span class="dot"></span><span class="dot"></span><span class="dot"></span></div>
                <div class="window-title" id="previewTitle">hello.js</div>
                <div class="window-spacer"></div>
              </div>
              <div class="code-body">
                <div class="line-numbers" id="lineNumbersView"><?php
                  $lineCount = substr_count($sampleCode, "\n") + 1;
                  for ($line = 1; $line <= $lineCount; $line++) {
                    echo '<span>' . $line . '</span>';
                  }
                ?></div>
                <pre id="previewPre"><code id="previewCode" class="language-javascript"><?php echo htmlspecialchars($sampleCode, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></code></pre>
              </div>
              <div class="watermark" id="watermarkView"></div>
            </article>
          </div>
        </section>
      </div>
    </section>
  </main>

  <input class="hidden-input" id="fileInput" type="file" accept=".txt,.js,.ts,.jsx,.tsx,.php,.html,.css,.py,.java,.sql,.json,.hs,.lhs,.md">
  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <script>
    const $ = (id) => document.getElementById(id);

    const themes = {
      night: { window: "#1f2430", text: "#f8fafc", bg1: "#0ea5e9", bg2: "#a855f7" },
      matrix: { window: "#07120d", text: "#d8ffe8", bg1: "#031b13", bg2: "#00d084" },
      paper: { window: "#fffaf0", text: "#263238", bg1: "#f3f4f6", bg2: "#f9d976" },
      synth: { window: "#20162f", text: "#fff6ff", bg1: "#ff2e88", bg2: "#00d4ff" },
      terminal: { window: "#050709", text: "#d9ffe2", bg1: "#111827", bg2: "#22c55e" },
      espresso: { window: "#271f1a", text: "#fff7ed", bg1: "#7c2d12", bg2: "#f59e0b" }
    };

    const languageExtensions = {
      js: "javascript",
      jsx: "javascript",
      ts: "javascript",
      tsx: "javascript",
      php: "php",
      html: "markup",
      htm: "markup",
      css: "css",
      py: "python",
      java: "java",
      sql: "sql",
      json: "json",
      hs: "haskell",
      lhs: "haskell"
    };

    const stateKeys = [
      "language", "tabSize", "windowTitle", "lineNumbers", "wrapCode", "theme",
      "windowColor", "textColor", "backgroundMode", "bgOne", "bgTwo",
      "gradientAngle", "captureWidth", "outerPadding", "codePadding", "fontSize",
      "lineHeight", "showHeader", "watermark", "watermarkText", "shadow", "border", "exportScale",
      "fileName"
    ];

    function escapeHtml(value) {
      return value.replace(/[&<>"']/g, (char) => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
      }[char]));
    }

    function tokenClass(type) {
      return {
        comment: "comment",
        string: "string",
        number: "number",
        keyword: "keyword",
        function: "function",
        operator: "operator",
        punctuation: "punctuation",
        variable: "variable",
        plain: "plain"
      }[type] || "plain";
    }

    function tokenColor(type) {
      return {
        comment: "#7f8ea3",
        string: "#78e0b6",
        number: "#ffcf5a",
        keyword: "#c792ea",
        function: "#82aaff",
        operator: "#89ddff",
        punctuation: "#c9d4e5",
        variable: $("textColor") ? $("textColor").value : "#f8fafc",
        plain: $("textColor") ? $("textColor").value : "#f8fafc"
      }[type] || ($("textColor") ? $("textColor").value : "#f8fafc");
    }

    function tokenizeLine(line, language) {
      const keywords = {
        javascript: "async await break case catch class const continue default delete do else export extends finally for from function if import in instanceof let new of return static super switch this throw try typeof var void while with yield true false null undefined",
        php: "abstract and array as break callable case catch class clone const continue declare default die do echo else elseif empty enddeclare endfor endforeach endif endswitch endwhile eval exit extends final finally fn for foreach function global goto if implements include include_once instanceof insteadof interface isset list namespace new or print private protected public require require_once return static switch throw trait try unset use var while xor true false null",
        python: "and as assert async await break class continue def del elif else except False finally for from global if import in is lambda None nonlocal not or pass raise return True try while with yield",
        java: "abstract assert boolean break byte case catch char class const continue default do double else enum extends final finally float for goto if implements import instanceof int interface long native new package private protected public return short static strictfp super switch synchronized this throw throws transient try void volatile while true false null",
        css: "align-items animation background border bottom color content display flex font gap grid height justify-content left margin max min padding position right text top transform transition width z-index",
        sql: "select from where join left right inner outer on group by order having insert into update delete create table alter drop values set as and or not null is like limit offset distinct union true false",
        json: "true false null",
        haskell: "as case class data default deriving do else forall hiding if import in infix infixl infixr instance let mdo module newtype of proc qualified rec then type where True False",
        markup: ""
      };
      const activeKeywords = new Set((keywords[language] || keywords.javascript).split(/\s+/).filter(Boolean));
      const tokens = [];
      const pattern = /(\/\/.*|--.*|#.*|\/\*.*?\*\/|\{-.*?-\}|<!--.*?-->|"(?:\\.|[^"\\])*"|'(?:\\.|[^'\\])*'|`(?:\\.|[^`\\])*`|\b\d+(?:\.\d+)?\b|\b[A-Za-z_$][\w$-]*(?=\s*\()|\b[A-Za-z_$][\w$-]*\b|[{}()[\].,;:]|[+\-*%=!<>|&?]+)/g;
      let lastIndex = 0;
      let match;

      while ((match = pattern.exec(line)) !== null) {
        if (match.index > lastIndex) {
          tokens.push({ type: "plain", text: line.slice(lastIndex, match.index) });
        }

        const text = match[0];
        let type = "plain";
        if (/^(\/\/|--|#|\/\*|\{-|<!--)/.test(text)) type = "comment";
        else if (/^["'`]/.test(text)) type = "string";
        else if (/^\d/.test(text)) type = "number";
        else if (/^[{}()[\].,;:]$/.test(text)) type = "punctuation";
        else if (/^[+\-*%=!<>|&?]+$/.test(text)) type = "operator";
        else if (activeKeywords.has(text)) type = "keyword";
        else if (/\b[A-Za-z_$][\w$-]*\b/.test(text) && line.slice(pattern.lastIndex).trimStart().startsWith("(")) type = "function";
        else if (/\b[A-Za-z_$][\w$-]*\b/.test(text)) type = "variable";

        tokens.push({ type, text });
        lastIndex = pattern.lastIndex;
      }

      if (lastIndex < line.length) {
        tokens.push({ type: "plain", text: line.slice(lastIndex) });
      }

      return tokens.length ? tokens : [{ type: "plain", text: " " }];
    }

    function customHighlight(code, language) {
      return code.split("\n").map((line) => (
        tokenizeLine(line, language).map((token) => (
          `<span class="token ${tokenClass(token.type)}">${escapeHtml(token.text)}</span>`
        )).join("")
      )).join("\n");
    }

    function toast(message) {
      const node = $("toast");
      node.textContent = message;
      node.classList.add("show");
      clearTimeout(window.toastTimer);
      window.toastTimer = setTimeout(() => node.classList.remove("show"), 1800);
    }

    function updateMetricLabels() {
      ["gradientAngle", "captureWidth", "outerPadding", "codePadding", "fontSize", "lineHeight", "exportScale"].forEach((id) => {
        const label = $(id + "Value");
        if (label) label.textContent = $(id).value;
      });
    }

    function backgroundValue() {
      const mode = $("backgroundMode").value;
      if (mode === "transparent") return "transparent";
      if (mode === "solid") return $("bgOne").value;
      return `linear-gradient(${$("gradientAngle").value}deg, ${$("bgOne").value}, ${$("bgTwo").value})`;
    }

    function measureCodeWidth() {
      const measureCanvas = measureCodeWidth.canvas || (measureCodeWidth.canvas = document.createElement("canvas"));
      const ctx = measureCanvas.getContext("2d");
      const code = $("codeInput").value || " ";
      const lines = code.split("\n");
      const fontSize = Number($("fontSize").value);
      const codePadding = Number($("codePadding").value);
      const outerPadding = Number($("outerPadding").value);
      const minWidth = Number($("captureWidth").value);
      const maxWidth = 4200;
      const safety = 36;
      const numberGap = $("lineNumbers").checked ? 16 : 0;
      let longestLineWidth = 0;
      let lineNumberWidth = 0;

      ctx.font = `${fontSize}px "JetBrains Mono", Consolas, Monaco, monospace`;
      lines.forEach((line) => {
        longestLineWidth = Math.max(longestLineWidth, ctx.measureText(line || " ").width);
      });

      if ($("lineNumbers").checked) {
        lineNumberWidth = ctx.measureText(String(lines.length)).width + numberGap;
      }

      const contentWidth = outerPadding * 2 + codePadding * 2 + lineNumberWidth + longestLineWidth + safety;
      return Math.min(Math.max(minWidth, Math.ceil(contentWidth)), maxWidth);
    }

    function render() {
      updateMetricLabels();

      const code = $("codeInput").value || " ";
      const language = $("language").value;
      const codeNode = $("previewCode");
      const lines = code.split("\n").length;
      const autoWidth = measureCodeWidth();

      codeNode.className = `language-${language}`;
      codeNode.innerHTML = customHighlight(code, language);

      $("lineNumbersView").innerHTML = Array.from({ length: lines }, (_, index) => `<span>${index + 1}</span>`).join("");
      $("lineNumbersView").style.display = $("lineNumbers").checked ? "grid" : "none";
      $("windowTop").style.display = $("showHeader").checked ? "flex" : "none";
      $("watermarkView").style.setProperty("--watermark-display", $("watermark").checked ? "block" : "none");
      $("watermarkView").textContent = $("watermarkText").value;
      $("previewTitle").textContent = $("windowTitle").value || "untitled";

      document.documentElement.style.setProperty("--capture-width", `${autoWidth}px`);
      document.documentElement.style.setProperty("--outer-padding", `${$("outerPadding").value}px`);
      document.documentElement.style.setProperty("--code-padding", `${$("codePadding").value}px`);
      document.documentElement.style.setProperty("--font-size", `${$("fontSize").value}px`);
      document.documentElement.style.setProperty("--line-height", $("lineHeight").value);
      document.documentElement.style.setProperty("--code-wrap", $("wrapCode").checked ? "pre-wrap" : "pre");
      document.documentElement.style.setProperty("--capture-bg", backgroundValue());
      document.documentElement.style.setProperty("--window-bg", $("windowColor").value);
      document.documentElement.style.setProperty("--window-shadow", $("shadow").checked ? "0 26px 80px rgba(0, 0, 0, .46)" : "none");
      document.documentElement.style.setProperty("--window-border", $("border").checked ? "1px solid rgba(255,255,255,.18)" : "0 solid transparent");
      document.documentElement.style.setProperty("--text", $("textColor").value);
      document.documentElement.style.setProperty("--code-text", $("textColor").value);

      $("codeInput").style.tabSize = $("tabSize").value;
      codeNode.style.color = $("textColor").value;
      $("previewPre").style.color = $("textColor").value;
      $("captureWidthValue").textContent = `${$("captureWidth").value} -> ${autoWidth}`;
      saveState();
    }

    function renderNow() {
      window.requestAnimationFrame(render);
    }

    function applyTheme(name) {
      const selected = themes[name];
      if (!selected) return;
      $("windowColor").value = selected.window;
      $("textColor").value = selected.text;
      $("bgOne").value = selected.bg1;
      $("bgTwo").value = selected.bg2;
      render();
    }

    function saveState() {
      const data = { code: $("codeInput").value };
      stateKeys.forEach((key) => {
        const element = $(key);
        data[key] = element.type === "checkbox" ? element.checked : element.value;
      });
      try {
        localStorage.setItem("capcode-state", JSON.stringify(data));
      } catch (error) {
        console.warn("Could not save CapCode state", error);
      }
    }

    function loadState() {
      const raw = localStorage.getItem("capcode-state");
      if (!raw) return;
      try {
        const data = JSON.parse(raw);
        if (typeof data.code === "string") $("codeInput").value = data.code;
        stateKeys.forEach((key) => {
          const element = $(key);
          if (!element || data[key] === undefined) return;
          if (element.type === "checkbox") element.checked = Boolean(data[key]);
          else element.value = data[key];
        });
      } catch (error) {
        console.warn("Could not load CapCode state", error);
      }
    }

    async function captureCanvas(type = "image/png") {
      let canvas = null;

      if (window.html2canvas) {
        try {
          canvas = await html2canvas($("capture"), {
            backgroundColor: $("backgroundMode").value === "transparent" ? null : undefined,
            scale: Number($("exportScale").value),
            useCORS: true
          });
        } catch (error) {
          console.warn("html2canvas failed, using native renderer", error);
        }
      }

      if (!canvas) {
        canvas = renderNativeCanvas();
      }

      return new Promise((resolve) => {
        if (type === "canvas") resolve(canvas);
        else canvas.toBlob((blob) => resolve(blob), type, .96);
      });
    }

    function hexToRgb(hex) {
      const value = hex.replace("#", "");
      const normalized = value.length === 3
        ? value.split("").map((char) => char + char).join("")
        : value;
      const number = parseInt(normalized, 16);
      return {
        r: (number >> 16) & 255,
        g: (number >> 8) & 255,
        b: number & 255
      };
    }

    function drawRoundRect(ctx, x, y, width, height, radius) {
      const r = Math.min(radius, width / 2, height / 2);
      ctx.beginPath();
      ctx.moveTo(x + r, y);
      ctx.arcTo(x + width, y, x + width, y + height, r);
      ctx.arcTo(x + width, y + height, x, y + height, r);
      ctx.arcTo(x, y + height, x, y, r);
      ctx.arcTo(x, y, x + width, y, r);
      ctx.closePath();
    }

    function renderNativeCanvas() {
      const scale = Number($("exportScale").value);
      const width = measureCodeWidth();
      const outerPadding = Number($("outerPadding").value);
      const codePadding = Number($("codePadding").value);
      const fontSize = Number($("fontSize").value);
      const lineHeight = fontSize * Number($("lineHeight").value);
      const headerHeight = $("showHeader").checked ? 42 : 0;
      const watermarkHeight = $("watermark").checked ? 34 : 0;
      const code = $("codeInput").value || " ";
      const lines = code.split("\n");
      const windowWidth = width - outerPadding * 2;
      const codeHeight = Math.max(lineHeight, lines.length * lineHeight);
      const height = outerPadding * 2 + headerHeight + codePadding * 2 + codeHeight + watermarkHeight;
      const canvas = document.createElement("canvas");
      const ctx = canvas.getContext("2d");

      canvas.width = Math.ceil(width * scale);
      canvas.height = Math.ceil(height * scale);
      ctx.scale(scale, scale);

      if ($("backgroundMode").value === "transparent") {
        ctx.clearRect(0, 0, width, height);
      } else if ($("backgroundMode").value === "solid") {
        ctx.fillStyle = $("bgOne").value;
        ctx.fillRect(0, 0, width, height);
      } else {
        const angle = Number($("gradientAngle").value) * Math.PI / 180;
        const cx = width / 2;
        const cy = height / 2;
        const length = Math.sqrt(width * width + height * height);
        const gradient = ctx.createLinearGradient(
          cx - Math.cos(angle) * length / 2,
          cy - Math.sin(angle) * length / 2,
          cx + Math.cos(angle) * length / 2,
          cy + Math.sin(angle) * length / 2
        );
        gradient.addColorStop(0, $("bgOne").value);
        gradient.addColorStop(1, $("bgTwo").value);
        ctx.fillStyle = gradient;
        ctx.fillRect(0, 0, width, height);
      }

      if ($("shadow").checked) {
        ctx.shadowColor = "rgba(0,0,0,.45)";
        ctx.shadowBlur = 36;
        ctx.shadowOffsetY = 18;
      }

      const x = outerPadding;
      const y = outerPadding;
      const contentHeight = headerHeight + codePadding * 2 + codeHeight + watermarkHeight;
      drawRoundRect(ctx, x, y, windowWidth, contentHeight, 8);
      ctx.fillStyle = $("windowColor").value;
      ctx.fill();
      ctx.shadowColor = "transparent";

      if ($("border").checked) {
        ctx.strokeStyle = "rgba(255,255,255,.22)";
        ctx.lineWidth = 1;
        ctx.stroke();
      }

      if ($("showHeader").checked) {
        const rgb = hexToRgb($("windowColor").value);
        ctx.fillStyle = `rgba(${Math.min(rgb.r + 18, 255)},${Math.min(rgb.g + 18, 255)},${Math.min(rgb.b + 18, 255)},.98)`;
        drawRoundRect(ctx, x, y, windowWidth, headerHeight, 8);
        ctx.fill();
        ctx.fillRect(x, y + headerHeight - 8, windowWidth, 8);

        [["#ff5f57", 0], ["#ffbd2e", 1], ["#28c840", 2]].forEach(([color, index]) => {
          ctx.beginPath();
          ctx.fillStyle = color;
          ctx.arc(x + 20 + index * 20, y + 21, 6, 0, Math.PI * 2);
          ctx.fill();
        });

        ctx.font = "700 13px Inter, Arial, sans-serif";
        ctx.fillStyle = "rgba(255,255,255,.78)";
        ctx.textAlign = "center";
        ctx.textBaseline = "middle";
        ctx.fillText($("windowTitle").value || "untitled", x + windowWidth / 2, y + headerHeight / 2 + 1);
      }

      ctx.font = `${fontSize}px "JetBrains Mono", Consolas, monospace`;
      ctx.textAlign = "left";
      ctx.textBaseline = "top";
      let textX = x + codePadding;
      if ($("lineNumbers").checked) {
        const numberWidth = ctx.measureText(String(lines.length)).width + 16;
        ctx.fillStyle = "rgba(255,255,255,.32)";
        lines.forEach((_, index) => {
          ctx.fillText(String(index + 1), x + codePadding, y + headerHeight + codePadding + index * lineHeight);
        });
        textX += numberWidth;
      }

      lines.forEach((line, lineIndex) => {
        let cursorX = textX;
        const cursorY = y + headerHeight + codePadding + lineIndex * lineHeight;
        tokenizeLine(line, $("language").value).forEach((token) => {
          ctx.fillStyle = tokenColor(token.type);
          ctx.fillText(token.text, cursorX, cursorY);
          cursorX += ctx.measureText(token.text).width;
        });
      });

      if ($("watermark").checked) {
        ctx.font = "800 11px Inter, Arial, sans-serif";
        ctx.fillStyle = "rgba(255,255,255,.42)";
        ctx.textAlign = "right";
        ctx.fillText($("watermarkText").value, x + windowWidth - codePadding, y + contentHeight - codePadding - 2);
      }

      return canvas;
    }

    function downloadBlob(blob, extension) {
      if (!blob) {
        toast("Could not create image");
        return;
      }
      const name = ($("fileName").value || "capcode").replace(/[^\w-]+/g, "-");
      const link = document.createElement("a");
      link.href = URL.createObjectURL(blob);
      link.download = `${name}.${extension}`;
      link.click();
      setTimeout(() => URL.revokeObjectURL(link.href), 1200);
    }

    async function exportRaster(type, extension) {
      try {
        const blob = await captureCanvas(type);
        downloadBlob(blob, extension);
        toast(`${extension.toUpperCase()} exported`);
      } catch (error) {
        console.warn(error);
      }
    }

    function exportSvg() {
      const width = measureCodeWidth();
      const padding = Number($("outerPadding").value);
      const language = $("language").selectedOptions[0].textContent;
      const title = escapeHtml($("windowTitle").value || "untitled");
      const lineHeight = Number($("fontSize").value) * Number($("lineHeight").value);
      const codeLines = ($("codeInput").value || " ").split("\n");
      const lines = Math.max(1, codeLines.length);
      const headerHeight = $("showHeader").checked ? 42 : 0;
      const height = (padding * 2) + headerHeight + (Number($("codePadding").value) * 2) + (lineHeight * lines) + ($("watermark").checked ? 36 : 0);
      const lineNumberHtml = codeLines.map((_, index) => `<span>${index + 1}</span>`).join("");
      const background = $("backgroundMode").value === "gradient"
        ? `<defs><linearGradient id="capcode-bg" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="${$("bgOne").value}"/><stop offset="100%" stop-color="${$("bgTwo").value}"/></linearGradient></defs><rect width="100%" height="100%" fill="url(#capcode-bg)"/>`
        : `<rect width="100%" height="100%" fill="${$("backgroundMode").value === "transparent" ? "transparent" : $("bgOne").value}"/>`;
      const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${width}" height="${Math.ceil(height)}" viewBox="0 0 ${width} ${Math.ceil(height)}">
  ${background}
  <foreignObject x="${padding}" y="${padding}" width="${width - (padding * 2)}" height="${height - (padding * 2)}">
    <div xmlns="http://www.w3.org/1999/xhtml" style="background:${$("windowColor").value};border-radius:8px;overflow:hidden;color:${$("textColor").value};font-family:JetBrains Mono,Consolas,monospace;box-shadow:0 26px 80px rgba(0,0,0,.46);">
      <style>
        .comment{color:#7f8ea3}.string{color:#78e0b6}.number{color:#ffcf5a}.keyword{color:#c792ea}.function{color:#82aaff}.operator{color:#89ddff}.punctuation{color:#c9d4e5}.variable,.plain{color:${$("textColor").value}}
      </style>
      <div style="height:42px;display:${$("showHeader").checked ? "flex" : "none"};align-items:center;justify-content:center;background:rgba(255,255,255,.06);font:700 13px Inter,Arial,sans-serif;">${title} - ${language}</div>
      <div style="display:grid;grid-template-columns:${$("lineNumbers").checked ? "auto minmax(0,1fr)" : "minmax(0,1fr)"};gap:16px;padding:${$("codePadding").value}px;font-size:${$("fontSize").value}px;line-height:${$("lineHeight").value};white-space:${$("wrapCode").checked ? "pre-wrap" : "pre"};">
        ${$("lineNumbers").checked ? `<div style="display:grid;color:rgba(255,255,255,.32);text-align:right;">${lineNumberHtml}</div>` : ""}
        <pre style="margin:0;background:transparent;color:${$("textColor").value};font:inherit;white-space:inherit;"><code>${customHighlight($("codeInput").value || " ", $("language").value)}</code></pre>
      </div>
      <div style="display:${$("watermark").checked ? "block" : "none"};padding:0 ${$("codePadding").value}px ${$("codePadding").value}px;text-align:right;font:800 11px Inter,Arial,sans-serif;color:rgba(255,255,255,.42);">${escapeHtml($("watermarkText").value)}</div>
    </div>
  </foreignObject>
</svg>`;
      downloadBlob(new Blob([svg], { type: "image/svg+xml" }), "svg");
      toast("SVG exported");
    }

    function renderSwatches() {
      const holder = $("themeSwatches");
      holder.innerHTML = Object.entries(themes).map(([name, theme]) => (
        `<button class="swatch" data-theme="${name}" title="${name}" style="background:linear-gradient(135deg,${theme.bg1},${theme.bg2});"></button>`
      )).join("");
      holder.querySelectorAll("button").forEach((button) => {
        button.addEventListener("click", () => {
          $("theme").value = button.dataset.theme;
          applyTheme(button.dataset.theme);
        });
      });
    }

    function reset() {
      localStorage.removeItem("capcode-state");
      window.location.reload();
    }

    function randomize() {
      const names = Object.keys(themes);
      $("theme").value = names[Math.floor(Math.random() * names.length)];
      $("gradientAngle").value = Math.floor(Math.random() * 360);
      $("captureWidth").value = 620 + Math.floor(Math.random() * 440);
      $("outerPadding").value = 24 + Math.floor(Math.random() * 88);
      $("fontSize").value = 13 + Math.floor(Math.random() * 8);
      applyTheme($("theme").value);
      toast("Fresh style applied");
    }

    function readFile(file) {
      if (!file) return;
      const reader = new FileReader();
      reader.onload = () => {
        $("codeInput").value = reader.result;
        const extension = file.name.split(".").pop().toLowerCase();
        if (languageExtensions[extension]) $("language").value = languageExtensions[extension];
        $("windowTitle").value = file.name.slice(0, 40);
        $("fileName").value = file.name.replace(/\.[^.]+$/, "") || "capcode";
        render();
        toast("File imported");
      };
      reader.readAsText(file);
    }

    function wireEvents() {
      stateKeys.forEach((key) => {
        const element = $(key);
        element.addEventListener("input", () => {
          if (key === "theme") applyTheme(element.value);
          else renderNow();
        });
        element.addEventListener("change", () => {
          if (key === "theme") applyTheme(element.value);
          else renderNow();
        });
      });

      ["input", "keyup", "paste", "cut", "compositionend"].forEach((eventName) => {
        $("codeInput").addEventListener(eventName, renderNow);
      });
      $("codeInput").addEventListener("keydown", (event) => {
        if (event.key === "Tab") {
          event.preventDefault();
          const input = event.currentTarget;
          const tab = " ".repeat(Number($("tabSize").value));
          input.setRangeText(tab, input.selectionStart, input.selectionEnd, "end");
          renderNow();
        }
      });

      $("pngBtn").addEventListener("click", () => exportRaster("image/png", "png"));
      $("jpgBtn").addEventListener("click", () => exportRaster("image/jpeg", "jpg"));
      $("svgBtn").addEventListener("click", exportSvg);
      $("copyImageBtn").addEventListener("click", async () => {
        try {
          const blob = await captureCanvas("image/png");
          if (!navigator.clipboard || !window.ClipboardItem) {
            downloadBlob(blob, "png");
            toast("Clipboard not available, PNG downloaded");
            return;
          }
          await navigator.clipboard.write([new ClipboardItem({ "image/png": blob })]);
          toast("Image copied");
        } catch (error) {
          console.warn(error);
          toast("Copy image is not available here");
        }
      });
      $("copyCodeBtn").addEventListener("click", async () => {
        await navigator.clipboard.writeText($("codeInput").value);
        toast("Code copied");
      });
      $("savePresetBtn").addEventListener("click", () => {
        saveState();
        toast("Preset saved");
      });
      $("resetBtn").addEventListener("click", reset);
      $("randomBtn").addEventListener("click", randomize);
      $("importBtn").addEventListener("click", () => $("fileInput").click());
      $("fileInput").addEventListener("change", (event) => readFile(event.target.files[0]));

      $("dropZone").addEventListener("dragover", (event) => {
        event.preventDefault();
        $("dropZone").style.borderColor = "rgba(40, 214, 179, .65)";
      });
      $("dropZone").addEventListener("dragleave", () => {
        $("dropZone").style.borderColor = "rgba(255, 255, 255, .08)";
      });
      $("dropZone").addEventListener("drop", (event) => {
        event.preventDefault();
        $("dropZone").style.borderColor = "rgba(255, 255, 255, .08)";
        readFile(event.dataTransfer.files[0]);
      });
    }

    window.addEventListener("DOMContentLoaded", () => {
      renderSwatches();
      loadState();
      wireEvents();
      render();
      window.addEventListener("load", render);
      setTimeout(render, 120);
      setTimeout(render, 500);
      if (window.lucide) lucide.createIcons();
    });
  </script>
</body>
</html>
