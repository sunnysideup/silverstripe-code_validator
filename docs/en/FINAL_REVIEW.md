# Final review

## Fixed
- tests/CodeValidatorTest.php: added missing `use SilverStripe\Dev\SapphireTest;` (the class is namespaced in SS6).

## ⚠️ Upgrade work still to do
- tests/CodeValidatorTest.php: the test shells out to `php framework/cli-script.php`, which does not exist in SS6, and its method is not prefixed `test`, so it never runs. It needs rewriting by hand.
