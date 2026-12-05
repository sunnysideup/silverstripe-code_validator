# Silverstripe code validator module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-code_validator.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-code_validator)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-code_validator/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-code_validator/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-code_validator/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-code_validator?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/code_validator/version)](https://packagist.org/packages/sunnysideup/code_validator)
[![License](https://poser.pugx.org/sunnysideup/code_validator/license)](https://packagist.org/packages/sunnysideup/code_validator)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/code_validator/d/monthly)](https://packagist.org/packages/sunnysideup/code_validator)


## TL;DR

see code.

```php


class MyObject extends DataObject 
{
    protected function onBeforeWrite() 
    {
        parent::onBeforeWrite();
        $obj = new ValidateCodeFieldForObject();
        $obj->CodeField = $obj->checkCode("CodeField", $this);
    }
}

```


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/code_validator
```

### Configuration



In the `_config` folder you will find the `code_validator.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `code_validator.yml.example` files into your
`mysite/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
