<?php

use SilverStripe\Dev\SapphireTest;
use Sunnysideup\CodeValidator\Api\ValidateCodeFieldForObject;

class CodeValidatorTest extends SapphireTest
{
    protected $usesDatabase = false;

    public function testCheckCodeCleansString()
    {
        $api = new ValidateCodeFieldForObject();
        $this->assertEquals('a-and-b-c', $api->checkCode('Code', 'a & b c'));
    }
}
