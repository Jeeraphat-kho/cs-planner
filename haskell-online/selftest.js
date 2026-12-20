// ทดสอบด้วยโค้ดจริงจากภาพ: module LM001 (countDigit) where + runTestTTAndExit
const fs = require('fs');
const path = require('path');
const ROOT = '/home/jeeraphat/Projects/cs-planner/haskell-online';

// ดึง normalizeMainModule ตัวจริงจาก index.html (ไม่ใช่ copy)
const html = fs.readFileSync(path.join(ROOT, 'index.html'), 'utf8');
const start = html.indexOf('var MODULE_HEADER');
const end = html.indexOf('let running = false;');
if (start < 0 || end < 0) throw new Error('extract failed');
const normalizeMainModule = new Function(html.slice(start, end) + '; return normalizeMainModule;')();

// โหลดชิมตัวจริง
const { injectHUnitShim } = require(path.join(ROOT, 'hunit-shim.js'));

const USER_CODE = `#!/usr/bin/env runghc
-- Jeeraphat (kla)
-- 690510692

module LM001 (countDigit) where

import Test.HUnit
import Text.ParserCombinators.ReadP (count)

countDigit :: Integer -> Integer -> Integer
countDigit digit num
  | abs num == 0 = 0
  | (abs num \`mod\` 10) == digit = 1 + countDigit digit (abs num \`div\` 10)
  | otherwise = countDigit digit (abs num \`div\` 10)

main :: IO ()
main =
  runTestTTAndExit $
  TestList
    [ "countDigit 1" ~: countDigit 3 13233 ~?= 3,
      "countDigit 2" ~: countDigit 0 1000 ~?= 3,
      "countDigit 3" ~: countDigit 7 0 ~?= 0,
      "countDigit 4" ~: countDigit 0 0 ~?= 0,
      "countDigit 5" ~: countDigit 5 (-55) ~?= 2,
      "countDigit 6" ~: countDigit 9 123 ~?= 0
    ]
`;

const modFix = normalizeMainModule(USER_CODE);
const prepared = injectHUnitShim(modFix.code);

console.log('module fix applied :', modFix.applied, '| reason:', modFix.reason);
console.log('hunit  fix applied :', prepared.applied, '| reason:', prepared.reason || '-');
console.log('has runTestTTAndExit:', prepared.code.includes('runTestTTAndExit ::'));
console.log('header line        :', prepared.code.split('\n').find(l => l.includes('module ')));
console.log('hunit import left  :', /^\s*import\s+Test\.HUnit\s*$/m.test(prepared.code));

fs.writeFileSync('/tmp/hs/user.json', JSON.stringify({
  code: prepared.code, version: '9.14.2', opt: 'O0', output: 'run'
}));
console.log('payload bytes      :', fs.statSync('/tmp/hs/user.json').size);
