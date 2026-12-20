/* HUnit shim สำหรับ Haskell Online
 *
 * play.haskell.org ไม่ได้ติดตั้งแพ็กเกจ HUnit ไว้ (มีแค่ base + บางแพ็กเกจ
 * เช่น QuickCheck / aeson / text) ทำให้โค้ดที่ import Test.HUnit คอมไพล์ไม่ผ่าน
 * ด้วย error GHC-87110 "Could not find module 'Test.HUnit'"
 *
 * ไฟล์นี้เก็บ API ของ HUnit (Base/Lang) ที่เขียนใหม่ด้วย base ล้วน แล้วให้
 * index.html แทน import Test.HUnit ด้วยชิมนี้ก่อนส่งโค้ดไปรัน
 *
 * ค่าคงที่ของ infix ต้องตรงกับ HUnit จริง ไม่งั้นจะได้
 *   "cannot mix '~:' [infix 1] and '~?=' [infix 1]"
 * ของจริงคือ:  infixr 0 ~:      ~?= ~=? ~? @?= @=? @?  เป็น infix 1
 */

// pragma ที่ต้องอยู่บนสุดของไฟล์ (ก่อน module header)
var HUNIT_PRAGMA = '{-# LANGUAGE FlexibleInstances #-}';

// import ที่ชิมต้องใช้ — จะถูกแทรกต่อจาก import สุดท้ายของผู้ใช้
// (ใน Haskell import ต้องมาก่อน declaration ทั้งหมด)
var HUNIT_IMPORTS = [
  'import Control.Exception (Exception, SomeException, fromException, throwIO, try)',
  'import Control.Monad (foldM)',
  'import Data.IORef (newIORef, modifyIORef\', readIORef)',
  'import System.Exit (exitFailure, exitSuccess)'
];

// declaration ของชิม — ต่อท้ายไฟล์ (ลำดับ declaration ใน Haskell ไม่มีผล)
var HUNIT_DECLS = [
  '',
  '-- ==== HUnit shim (play.haskell.org ไม่มี Test.HUnit) ====',
  'data Test = TestCase Assertion',
  '          | TestList [Test]',
  '          | TestLabel String Test',
  '',
  'type Assertion = IO ()',
  '',
  'data Counts = Counts { cases :: Int, tried :: Int, errors :: Int, failures :: Int }',
  '',
  'instance Show Counts where',
  '  show c = show (cases c) ++ " cases, " ++ show (tried c) ++ " tried, "',
  '        ++ show (errors c) ++ " errors, " ++ show (failures c) ++ " failures"',
  '',
  'newtype HUnitFailure = HUnitFailure String',
  '',
  'instance Show HUnitFailure where',
  '  show (HUnitFailure m) = m',
  '',
  'instance Exception HUnitFailure',
  '',
  '-- | คลาสเดียวกับ HUnit: ทำให้ "label" ~: อะไรก็ได้ที่เป็น Test/Assertion',
  'class Testable t where',
  '  test :: t -> Test',
  '',
  'instance Testable Test where',
  '  test = id',
  '',
  'instance Testable (IO ()) where',
  '  test a = TestCase a',
  '',
  'instance Testable [Test] where',
  '  test = TestList',
  '',
  'assertFailure :: String -> Assertion',
  'assertFailure msg = throwIO (HUnitFailure msg)',
  '',
  'assertString :: String -> Assertion',
  'assertString = assertFailure',
  '',
  'assertBool :: String -> Bool -> Assertion',
  'assertBool msg b = if b then return () else assertFailure msg',
  '',
  'assertEqual :: (Eq a, Show a) => String -> a -> a -> Assertion',
  'assertEqual msg expected actual',
  '  | expected == actual = return ()',
  '  | otherwise = assertFailure $',
  '      (if null msg then "" else msg ++ "\\n")',
  '      ++ "expected: " ++ show expected',
  '      ++ "\\n but got: " ++ show actual',
  '',
  '-- | expected ~=? actual  (คืน Test จึงเอาไปประกอบกับ ~: ได้)',
  '(~=?) :: (Eq a, Show a) => a -> a -> Test',
  'expected ~=? actual = TestCase (assertEqual "" expected actual)',
  '',
  '-- | actual ~?= expected',
  '(~?=) :: (Eq a, Show a) => a -> a -> Test',
  'actual ~?= expected = TestCase (assertEqual "" expected actual)',
  '',
  '-- | เวอร์ชันที่คืน Assertion ใช้ใน TestCase ได้',
  '(@=?) :: (Eq a, Show a) => a -> a -> Assertion',
  'expected @=? actual = assertEqual "" expected actual',
  '',
  '(@?=) :: (Eq a, Show a) => a -> a -> Assertion',
  'actual @?= expected = assertEqual "" expected actual',
  '',
  '-- | "label" ~: test  — infixr 0 เหมือน HUnit จริง',
  '(~:) :: Testable t => String -> t -> Test',
  'label ~: t = TestLabel label (test t)',
  '',
  '-- | condition ~? "message"',
  '(~?) :: Bool -> String -> Test',
  'cond ~? msg = TestCase (assertBool msg cond)',
  '',
  '(@?) :: Bool -> String -> Assertion',
  'cond @? msg = assertBool msg cond',
  '',
  'infix 1 ~?=, ~=?, @?=, @=?, ~?, @?',
  'infixr 0 ~:',
  '',
  '-- | controller แบบข้อความ (เทียบเท่า data PutText ของ HUnit.Text)',
  'data PutText st = PutText (String -> Bool -> st -> IO st) st',
  '',
  'showCounts :: Counts -> String',
  'showCounts c = "Cases: " ++ show (cases c) ++ "  Tried: " ++ show (tried c)',
  '            ++ "  Errors: " ++ show (errors c) ++ "  Failures: " ++ show (failures c)',
  '',
  '-- | รันทุก Test แล้วคืน (Counts, บรรทัดผลลัพธ์)',
  'runTestChunks :: Test -> IO (Counts, [String])',
  'runTestChunks t = do',
  '  ref <- newIORef (Counts 0 0 0 0)',
  '  out <- newIORef []',
  '  let bump f = modifyIORef\' ref f',
  '      logLine s = modifyIORef\' out (\\xs -> xs ++ [s])',
  '      runOne path a = do',
  '        bump (\\c -> c { cases = cases c + 1, tried = tried c + 1 })',
  '        r <- try a :: IO (Either SomeException ())',
  '        case r of',
  '          Right _ -> return ()',
  '          Left e -> case fromException e of',
  '            Just (HUnitFailure msg) -> do',
  '              bump (\\c -> c { failures = failures c + 1 })',
  '              logLine ("### Failure in: " ++ path)',
  '              logLine msg',
  '            Nothing -> do',
  '              bump (\\c -> c { errors = errors c + 1 })',
  '              logLine ("### Error in: " ++ path)',
  '              logLine (show e)',
  '      go path (TestCase a) = runOne path a',
  '      go path (TestList ts) = mapM_ (go path) ts',
  '      go path (TestLabel l ti) = go (if null path then l else path ++ "." ++ l) ti',
  '  go "" t',
  '  counts <- readIORef ref',
  '  ls <- readIORef out',
  '  return (counts, ls ++ [showCounts counts])',
  '',
  '-- | runTestText (PutText put s0) t — put ทีละบรรทัด, isFinal=True เฉพาะบรรทัดสรุป',
  'runTestText :: PutText st -> Test -> IO (Counts, st)',
  'runTestText (PutText put us0) t = do',
  '  (counts, chunks) <- runTestChunks t',
  '  let n = length chunks',
  '  st <- foldM (\\s (i, txt) -> put txt (i == n - 1) s) us0 (zip [1 ..] chunks)',
  '  return (counts, st)',
  '',
  '-- | runTestTT: พิมพ์ผลทาง stdout (หน้าเว็บอ่าน stdout ไปแสดง)',
  'runTestTT :: Test -> IO Counts',
  'runTestTT t = do',
  '  (counts, ()) <- runTestText (PutText (\\s _ _ -> putStrLn s >> return ()) ()) t',
  '  return counts',
  '',
  '-- | runTestTT + exitFailure เมื่อมี error/failure (เหมือน HUnit จริง)',
  'runTestTTAndExit :: Test -> IO ()',
  'runTestTTAndExit t = do',
  '  c <- runTestTT t',
  '  if errors c == 0 && failures c == 0 then exitSuccess else exitFailure',
  '',
  '-- | เหมือน runTestTT แต่คืนจำนวน failure+error ให้เอาไปใช้ต่อได้ง่าย ๆ',
  'runTestTTFailed :: Test -> IO Int',
  'runTestTTFailed t = do',
  '  c <- runTestTT t',
  '  return (failures c + errors c)',
  '-- ==== จบ HUnit shim ===='
];

// โมดูลที่ชิมแทนได้ทั้งหมด (Base/Lang คือ API ที่ชิมมีให้)
var SHIMMED_MODULE = /^Test\.HUnit(?:\.(?:Base|Lang|Text))?$/;

/**
 * แทน import Test.HUnit ด้วยชิม
 * @param {string} src โค้ดที่ผู้ใช้เขียน
 * @returns {{code: string, applied: boolean, reason?: string}}
 */
function injectHUnitShim(src) {
  var lines = src.split('\n');
  var found = false;
  var qualified = false;
  var kept = [];

  for (var i = 0; i < lines.length; i++) {
    var line = lines[i];
    var m = /^\s*import\s+(?:qualified\s+)?(Test\.HUnit[\w.]*)\s*(?:as\s+(\S+))?/.exec(line);
    if (m && SHIMMED_MODULE.test(m[1])) {
      found = true;
      // import qualified ... as X ใช้แทนกันตรง ๆ ไม่ได้ (ต้องมีชื่อโมดูล)
      if (/\bqualified\b/.test(line) || m[2]) qualified = true;
      continue;
    }
    kept.push(line);
  }

  if (!found) return { code: src, applied: false };
  if (qualified) return { code: src, applied: false, reason: 'qualified' };

  var lastImport = -1, moduleLine = -1;
  for (var j = 0; j < kept.length; j++) {
    if (/^\s*import\s/.test(kept[j])) lastImport = j;
    if (/^\s*module\s+[\w.]+\s*(\([^)]*\))?\s*where\b/.test(kept[j])) moduleLine = j;
  }

  // หาที่วาง import ของชิม: ต่อจาก import สุดท้าย หรือหลัง module header
  // ถ้าไม่มีทั้งคู่ ให้ข้าม pragma/คอมเมนต์/บรรทัดว่างที่อยู่ต้นไฟล์ไปก่อน
  var insertAt;
  if (lastImport >= 0) insertAt = lastImport + 1;
  else if (moduleLine >= 0) insertAt = moduleLine + 1;
  else {
    insertAt = 0;
    while (insertAt < kept.length && /^\s*(?:\{-#|--|$)/.test(kept[insertAt])) insertAt++;
  }

  var out = kept.slice();
  out.splice.apply(out, [insertAt, 0].concat(HUNIT_IMPORTS));

  // language pragma ต้องอยู่บนสุดของไฟล์ (ก่อน module header)
  if (!/FlexibleInstances/.test(src)) out.unshift(HUNIT_PRAGMA);

  var code = out.concat(HUNIT_DECLS).join('\n');
  return { code: code, applied: true };
}

if (typeof module !== 'undefined') module.exports = { injectHUnitShim: injectHUnitShim };
