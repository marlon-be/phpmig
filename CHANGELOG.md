CHANGELOG
=========

### 1.8.0 (unreleased)

    * Added support for Symfony 6.4 LTS and 7.x
    * Added support for PHP 8.1 through 8.5
    * Dropped support for Symfony 5 and PHP 7.x
    * BC break: removed DialogHelper from Migration; use QuestionHelper via setQuestionHelper()
    * BC break: Migration::ask() and Migration::confirm() now require InputInterface via setInput()
    * Replaced Travis CI with GitHub Actions

### 0.5.0 (2013-06-26)

    * Removed pear as an installation option
    * BC break: visibility of init method on migration classes changed from protected to public
    * BC break: pimple/pimple is no longer installed as a dependency of phpmig