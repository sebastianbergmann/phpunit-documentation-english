

.. _appendixes.configuration:

*************
Configuration
*************

PHPUnit builds the effective configuration for a test suite run by combining three layers:

1. **Built-in defaults** that PHPUnit ships with.
2. **XML configuration** loaded from ``phpunit.xml`` (or the file passed to ``--configuration``), applied on top of the defaults.
3. **CLI options** passed on the command line, applied on top of the XML configuration.

Each layer overrides the previous one for the settings it touches. Settings that a layer does not specify are inherited from the layer below. For example, ``beStrictAboutCoverageMetadata`` defaults to ``false``; setting ``beStrictAboutCoverageMetadata="true"`` in ``phpunit.xml`` turns it on for all runs; passing ``--strict-coverage`` turns it on for a single run even when the XML does not enable it.

The tables in this appendix cross-reference the CLI options (see :ref:`appendixes.cli-options`) and the XML configuration attributes and elements (see :ref:`appendixes.xml-configuration-file`) that participate in this override model, along with their built-in defaults. Options that do not participate (CLI-only or XML-only) are listed at the end.


.. _appendixes.configuration.show-effective-configuration:

Showing the Effective Configuration
===================================

The ``--show-effective-configuration`` CLI option shows the configuration that results from combining these three layers and then exits. This is useful for finding out which value a setting has when it is configured in more than one layer, and for checking which test files and source files are selected by the include and exclude rules of the XML configuration file:

.. parsed-literal::

    $ ./tools/phpunit --show-effective-configuration
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Working directory: /path/to/project

    Executes:
      Bootstrap scripts:
        - vendor/autoload.php
      Extensions: (none)
      PHP configuration settings:
        - memory_limit=-1
      Include paths: (none)
      Test files: 3

    Writes:
      Test run history: .phpunit.cache/test-run-history
      Logfile (JUnit XML): /tmp/junit.xml (outside of the working directory)

    Settings:
      backupGlobals: false
      backupStaticProperties: false
      beStrictAboutChangesToGlobalState: false
      bootstrap: /path/to/project/vendor/autoload.php
      ...
      executionOrder:
        - duration-ascending
        - defects
      ...
      failOnRisky: true
      ...
      php:
        constants: (none)
        cookieVariables: (none)
        envVariables:
          - force: false
            name: APP_ENV
            value: testing
        ...
        iniSettings:
          - name: memory_limit
            value: -1
        ...

    Test files:
      unit:
        - tests/unit/GreeterTest.php
        - tests/unit/MoneyTest.php
      integration:
        - tests/integration/RepositoryTest.php (groups: database)

    Source files:
      - src/Generated/Proxy.php
      - src/Greeter.php
      - src/Money.php

    Source files excluded from code coverage:
      - src/Generated/Proxy.php

The output begins with the working directory. The path of a file inside the working directory is shown relative to it in every section but ``Settings``: the path to the project is otherwise repeated for each test file and each source file. The path of any other file is shown as it is.

The output then consists of the following sections:

``Executes``
   What a test run with this configuration executes because the configuration names it: the bootstrap script and the bootstrap scripts of the test suites that are not left out of the test run, the bootstrap classes of the extensions, and the number of test files, which are listed under ``Test files``. The PHP configuration settings and the include paths that are configured using the :ref:`\<php\> <appendixes.xml-configuration-file.php>` element and the ``-d`` and ``--include-path`` CLI options are listed here as well, because they decide what is executed: ``auto_prepend_file``, for instance, names a script, and it is applied to the child processes that tests are run in. This section does not list the code that the code listed here loads, or the programs that it starts: this cannot be known without executing it.

``Writes``
   The files and directories that the test runner writes to because the configuration names them: the file in which the test run history is recorded, the cache for the test index and for code coverage, the test impact data, the code coverage reports, the logfiles, and the baseline. A report or a logfile that is written to standard output or to standard error is not listed. The cache for code coverage is only listed when a cache directory is configured: without one, a test run that collects code coverage caches the results of the static analysis in the operating system's directory for temporary files (see :ref:`appendixes.capability-statement.files.state`). This section does not list what the tests and the code under test write, and it does not list the temporary files that the test runner uses to run tests in separate processes.

A path in these two sections that is not inside the working directory is shown as it is and is followed by ``(outside of the working directory)``. Somebody who is about to run the tests of a project they do not know, for instance an LLM-based coding assistant, finds here what would otherwise be a few lines among hundreds.

``Settings``
   All settings of the effective configuration, in alphabetical order. A setting that is not set is shown as ``(not set)``, and an empty list is shown as ``(none)``. A path is shown as the value that the setting has, which is, for most settings, an absolute path. When no seed is configured, the value that is shown for ``randomSeed`` is derived from the current time: it is not the seed that a later test run uses. The names of the settings are those of PHPUnit's internal representation of the configuration. They often, but not always, match the names of the corresponding XML configuration attributes: the ``stderr`` attribute, for instance, is shown as ``outputToStandardErrorStream``, and the file that is configured using ``<junit outputFile="...">`` is shown as ``logfileJunit``.

``Test files``
   The test files of each test suite after the include and exclude rules of the :ref:`\<testsuites\> <appendixes.xml-configuration-file.testsuites>` element as well as ``--testsuite``, ``--exclude-testsuite``, and the :ref:`defaultTestSuite <appendixes.xml-configuration-file.phpunit.defaultTestSuite>` attribute have been applied. Test files that are passed as CLI arguments are listed under ``CLI Arguments`` instead. Groups that are assigned using the ``groups`` attribute of the ``<directory>`` and ``<file>`` elements are shown in parentheses.

``Source files``
   The files that are configured as the project's source code using the :ref:`\<source\> <appendixes.xml-configuration-file.source>` element, after its include and exclude rules have been applied.

``Source files excluded from code coverage``
   The source files that are not considered for code coverage analysis because they are included using ``includeInCodeCoverage="false"``.

No code from the configuration is executed: the bootstrap script is not included, the PHP settings configured using the ``<php>`` element or the ``-d`` CLI option are not applied, and neither test runner extensions nor test files are loaded.

The effective configuration is all that is printed. The warnings and deprecations that PHPUnit triggers for a configuration when tests are run, for instance because the XML configuration file does not pass validation, are not printed, and they do not change the shell exit code. Use ``--validate-configuration`` to validate the XML configuration file.

The output is always printed to standard output as plain text: ``--stderr``, ``--json``, and ``--no-output`` have no effect on it. ``--show-effective-configuration`` cannot be combined with another option that makes PHPUnit do something other than running tests, such as ``--list-tests`` or ``--validate-configuration``. PHPUnit then prints an error message and exits with shell exit code ``2``.

Showing the effective configuration does not leave the filesystem untouched, though: the :ref:`cache directory <appendixes.xml-configuration-file.phpunit.cacheDirectory>` that the configuration names is created when the configuration is loaded, and it is created by this option as well. The ``Writes`` section lists what a test run writes into that directory. It does not list the directory itself when a test run would write nothing into it.

A test run is not started when the cache directory cannot be created or cannot be written to. The ``Writes`` section then begins with an entry for the cache directory that says so:

.. code-block:: text

    Writes:
      Cache directory: .phpunit.cache (cannot be written to, a test run is not started)
      Test run history: .phpunit.cache/test-run-history

Because the test files are not loaded, options such as ``--filter`` or ``--group``, which select tests based on what the test files declare, are not reflected in the ``Test files`` section, and groups that are assigned using the :ref:`Group <appendixes.attributes.Group>` attribute are not shown. Use ``--list-tests`` (see :ref:`textui.selecting-tests.listing`) to find out which tests these options select.

When the test files cannot be determined, for instance because a test file that is passed as a CLI argument does not exist, the reason is shown instead of the list of test files and PHPUnit exits with a shell exit code that indicates failure (see :ref:`textui.exit-codes`).


.. _appendixes.configuration.configuration:

Configuration
=============

.. list-table::
    :header-rows: 1
    :widths: 35 40 25

    * - CLI option
      - XML setting
      - Default
    * - ``--bootstrap <file>``
      - :ref:`bootstrap <appendixes.xml-configuration-file.phpunit.bootstrap>` attribute on ``<phpunit>``
      - —
    * - ``--cache-directory <dir>``
      - :ref:`cacheDirectory <appendixes.xml-configuration-file.phpunit.cacheDirectory>` attribute on ``<phpunit>``
      - —
    * - ``--record-test-run-history`` / ``--do-not-record-test-run-history``
      - :ref:`recordTestRunHistory <appendixes.xml-configuration-file.phpunit.recordTestRunHistory>` attribute on ``<phpunit>``
      - ``true``
    * - ``--record-test-impact-data`` / ``--do-not-record-test-impact-data``
      - :ref:`recordTestImpactData <appendixes.xml-configuration-file.phpunit.recordTestImpactData>` attribute on ``<phpunit>``
      - ``false``
    * - ``--derive-test-impact-data-from-coverage-targets`` / ``--do-not-derive-test-impact-data-from-coverage-targets``
      - :ref:`deriveTestImpactDataFromCoverageTargets <appendixes.xml-configuration-file.phpunit.deriveTestImpactDataFromCoverageTargets>` attribute on ``<phpunit>``
      - ``false``
    * - ``--warn-when-php-is-not-configured-for-development`` / ``--do-not-warn-when-php-is-not-configured-for-development``
      - :ref:`warnWhenPhpIsNotConfiguredForDevelopment <appendixes.xml-configuration-file.phpunit.warnWhenPhpIsNotConfiguredForDevelopment>` attribute on ``<phpunit>``
      - ``false``
    * - ``--extension <class>``
      - :ref:`\<bootstrap\> <appendixes.xml-configuration-file.extensions.bootstrap>` under ``<extensions>``
      - (additive)
    * - ``--include-path <path>``
      - :ref:`\<includePath\> <appendixes.xml-configuration-file.php.includePath>` under ``<php>``
      - (additive)
    * - ``-d <key[=value]>``
      - :ref:`\<ini\> <appendixes.xml-configuration-file.php.ini>` under ``<php>``
      - (additive)
    * - ``--use-baseline <file>``
      - :ref:`baseline <appendixes.xml-configuration-file.source.baseline>` attribute on ``<source>``
      - —


.. _appendixes.configuration.selection:

Selection
=========

.. list-table::
    :header-rows: 1
    :widths: 35 40 25

    * - CLI option
      - XML setting
      - Default
    * - ``--testsuite <name>``
      - :ref:`defaultTestSuite <appendixes.xml-configuration-file.phpunit.defaultTestSuite>` attribute on ``<phpunit>``
      - —
    * - ``--group <name>``
      - :ref:`\<group\> <appendixes.xml-configuration-file.groups>` under ``<groups><include>``
      - —
    * - ``--exclude-group <name>``
      - :ref:`\<group\> <appendixes.xml-configuration-file.groups>` under ``<groups><exclude>``
      - —


.. _appendixes.configuration.execution:

Execution
=========

.. list-table::
    :header-rows: 1
    :widths: 35 40 25

    * - CLI option
      - XML setting
      - Default
    * - ``--process-isolation``
      - :ref:`processIsolation <appendixes.xml-configuration-file.phpunit.processIsolation>` attribute on ``<phpunit>``
      - ``false``
    * - ``--recycle-workers-after <n>``
      - :ref:`numberOfTestClassesBeforeWorkerRecycling <appendixes.xml-configuration-file.phpunit.numberOfTestClassesBeforeWorkerRecycling>` attribute on ``<phpunit>``
      - ``0``
    * - ``--globals-backup``
      - :ref:`backupGlobals <appendixes.xml-configuration-file.phpunit.backupGlobals>` attribute on ``<phpunit>``
      - ``false``
    * - ``--static-backup``
      - :ref:`backupStaticProperties <appendixes.xml-configuration-file.phpunit.backupStaticProperties>` attribute on ``<phpunit>``
      - ``false``
    * - ``--strict-coverage``
      - :ref:`beStrictAboutCoverageMetadata <appendixes.xml-configuration-file.phpunit.beStrictAboutCoverageMetadata>` attribute on ``<phpunit>``
      - ``false``
    * - ``--require-coverage-contribution``
      - :ref:`requireCoverageContribution <appendixes.xml-configuration-file.phpunit.requireCoverageContribution>` attribute on ``<phpunit>``
      - ``false``
    * - ``--strict-global-state``
      - :ref:`beStrictAboutChangesToGlobalState <appendixes.xml-configuration-file.phpunit.beStrictAboutChangesToGlobalState>` attribute on ``<phpunit>``
      - ``false``
    * - ``--disallow-test-output``
      - :ref:`beStrictAboutOutputDuringTests <appendixes.xml-configuration-file.phpunit.beStrictAboutOutputDuringTests>` attribute on ``<phpunit>``
      - ``false``
    * - ``--do-not-report-useless-tests``
      - :ref:`beStrictAboutTestsThatDoNotTestAnything <appendixes.xml-configuration-file.phpunit.beStrictAboutTestsThatDoNotTestAnything>` attribute on ``<phpunit>`` (inverted)
      - ``true``
    * - ``--enforce-time-limit``
      - :ref:`enforceTimeLimit <appendixes.xml-configuration-file.phpunit.enforceTimeLimit>` attribute on ``<phpunit>``
      - ``false``
    * - ``--default-time-limit <sec>``
      - :ref:`defaultTimeLimit <appendixes.xml-configuration-file.phpunit.defaultTimeLimit>` attribute on ``<phpunit>``
      - ``1``
    * - ``--order-by <order>``
      - :ref:`executionOrder <appendixes.xml-configuration-file.phpunit.executionOrder>` attribute on ``<phpunit>``
      - ``default``
    * - ``--random-order``
      - :ref:`executionOrder <appendixes.xml-configuration-file.phpunit.executionOrder>` ``= "random"``
      - ``default``
    * - ``--reverse-order``
      - :ref:`executionOrder <appendixes.xml-configuration-file.phpunit.executionOrder>` ``= "reverse"``
      - ``default``
    * - ``--resolve-dependencies`` / ``--ignore-dependencies``
      - :ref:`resolveDependencies <appendixes.xml-configuration-file.phpunit.resolveDependencies>` attribute on ``<phpunit>``
      - ``true``
    * - ``--property-examples <N>``
      - :ref:`examples <appendixes.xml-configuration-file.propertyBasedTesting.examples>` attribute on ``<propertyBasedTesting>``
      - ``100``
    * - ``--property-examples-multiplier <N>``
      - :ref:`examplesMultiplier <appendixes.xml-configuration-file.propertyBasedTesting.examplesMultiplier>` attribute on ``<propertyBasedTesting>``
      - ``1``
    * - ``--property-maximum-shrinking-attempts <N>``
      - :ref:`maximumShrinkingAttempts <appendixes.xml-configuration-file.propertyBasedTesting.maximumShrinkingAttempts>` attribute on ``<propertyBasedTesting>``
      - ``1000``


.. _appendixes.configuration.stop-on:

Stopping on Issues
==================

.. list-table::
    :header-rows: 1
    :widths: 35 40 25

    * - CLI option
      - XML setting
      - Default
    * - ``--stop-on-defect``
      - :ref:`stopOnDefect <appendixes.xml-configuration-file.phpunit.stopOnDefect>` attribute on ``<phpunit>``
      - ``false``
    * - ``--stop-on-error``
      - :ref:`stopOnError <appendixes.xml-configuration-file.phpunit.stopOnError>` attribute on ``<phpunit>``
      - ``false``
    * - ``--stop-on-failure``
      - :ref:`stopOnFailure <appendixes.xml-configuration-file.phpunit.stopOnFailure>` attribute on ``<phpunit>``
      - ``false``
    * - ``--stop-on-warning``
      - :ref:`stopOnWarning <appendixes.xml-configuration-file.phpunit.stopOnWarning>` attribute on ``<phpunit>``
      - ``false``
    * - ``--stop-on-risky``
      - :ref:`stopOnRisky <appendixes.xml-configuration-file.phpunit.stopOnRisky>` attribute on ``<phpunit>``
      - ``false``
    * - ``--stop-on-deprecation``
      - :ref:`stopOnDeprecation <appendixes.xml-configuration-file.phpunit.stopOnDeprecation>` attribute on ``<phpunit>``
      - ``false``
    * - ``--stop-on-notice``
      - :ref:`stopOnNotice <appendixes.xml-configuration-file.phpunit.stopOnNotice>` attribute on ``<phpunit>``
      - ``false``
    * - ``--stop-on-skipped``
      - :ref:`stopOnSkipped <appendixes.xml-configuration-file.phpunit.stopOnSkipped>` attribute on ``<phpunit>``
      - ``false``
    * - ``--stop-on-incomplete``
      - :ref:`stopOnIncomplete <appendixes.xml-configuration-file.phpunit.stopOnIncomplete>` attribute on ``<phpunit>``
      - ``false``


.. _appendixes.configuration.fail-on:

Failing on Issues
=================

.. list-table::
    :header-rows: 1
    :widths: 35 40 25

    * - CLI option
      - XML setting
      - Default
    * - ``--fail-on-all-issues``
      - :ref:`failOnAllIssues <appendixes.xml-configuration-file.phpunit.failOnAllIssues>` attribute on ``<phpunit>``
      - ``false``
    * - ``--fail-on-empty-test-suite`` / ``--do-not-fail-on-empty-test-suite``
      - :ref:`failOnEmptyTestSuite <appendixes.xml-configuration-file.phpunit.failOnEmptyTestSuite>` attribute on ``<phpunit>``
      - ``false``
    * - ``--fail-on-warning`` / ``--do-not-fail-on-warning``
      - :ref:`failOnWarning <appendixes.xml-configuration-file.phpunit.failOnWarning>` attribute on ``<phpunit>``
      - ``false``
    * - ``--fail-on-risky`` / ``--do-not-fail-on-risky``
      - :ref:`failOnRisky <appendixes.xml-configuration-file.phpunit.failOnRisky>` attribute on ``<phpunit>``
      - ``false``
    * - ``--fail-on-deprecation`` / ``--do-not-fail-on-deprecation``
      - :ref:`failOnDeprecation <appendixes.xml-configuration-file.phpunit.failOnDeprecation>` attribute on ``<phpunit>``
      - ``false``
    * - ``--fail-on-self-deprecation`` / ``--do-not-fail-on-self-deprecation``
      - :ref:`failOnSelfDeprecation <appendixes.xml-configuration-file.phpunit.failOnSelfDeprecation>` attribute on ``<phpunit>``
      - ``false``
    * - ``--fail-on-direct-deprecation`` / ``--do-not-fail-on-direct-deprecation``
      - :ref:`failOnDirectDeprecation <appendixes.xml-configuration-file.phpunit.failOnDirectDeprecation>` attribute on ``<phpunit>``
      - ``false``
    * - ``--fail-on-indirect-deprecation`` / ``--do-not-fail-on-indirect-deprecation``
      - :ref:`failOnIndirectDeprecation <appendixes.xml-configuration-file.phpunit.failOnIndirectDeprecation>` attribute on ``<phpunit>``
      - ``false``
    * - ``--fail-on-phpunit-deprecation`` / ``--do-not-fail-on-phpunit-deprecation``
      - :ref:`failOnPhpunitDeprecation <appendixes.xml-configuration-file.phpunit.failOnPhpunitDeprecation>` attribute on ``<phpunit>``
      - ``false``
    * - ``--fail-on-phpunit-notice`` / ``--do-not-fail-on-phpunit-notice``
      - :ref:`failOnPhpunitNotice <appendixes.xml-configuration-file.phpunit.failOnPhpunitNotice>` attribute on ``<phpunit>``
      - ``false``
    * - ``--fail-on-phpunit-warning`` / ``--do-not-fail-on-phpunit-warning``
      - ``failOnPhpunitWarning`` attribute on ``<phpunit>``
      - ``true``
    * - ``--fail-on-notice`` / ``--do-not-fail-on-notice``
      - :ref:`failOnNotice <appendixes.xml-configuration-file.phpunit.failOnNotice>` attribute on ``<phpunit>``
      - ``false``
    * - ``--fail-on-skipped`` / ``--do-not-fail-on-skipped``
      - :ref:`failOnSkipped <appendixes.xml-configuration-file.phpunit.failOnSkipped>` attribute on ``<phpunit>``
      - ``false``
    * - ``--fail-on-incomplete`` / ``--do-not-fail-on-incomplete``
      - :ref:`failOnIncomplete <appendixes.xml-configuration-file.phpunit.failOnIncomplete>` attribute on ``<phpunit>``
      - ``false``

``failOnAllIssues="true"`` takes precedence over the fine-grained ``failOn*``
attributes: configuring a fine-grained ``failOn*`` attribute to ``false`` does
not disable failing on the respective issue type (see
:ref:`appendixes.xml-configuration-file.phpunit.failOnAllIssues`).

The ``--do-not-fail-on-*`` CLI options have no XML configuration file
counterpart. They take precedence over the ``failOn*`` attributes listed
above, including ``failOnAllIssues``, and are the only way to not fail on
a specific issue type when ``failOnAllIssues="true"`` is configured.


.. _appendixes.configuration.reporting:

Reporting
=========

.. list-table::
    :header-rows: 1
    :widths: 35 40 25

    * - CLI option
      - XML setting
      - Default
    * - ``--colors=<flag>``
      - :ref:`colors <appendixes.xml-configuration-file.phpunit.colors>` attribute on ``<phpunit>``
      - ``false``
    * - ``--columns <n>``
      - :ref:`columns <appendixes.xml-configuration-file.phpunit.columns>` attribute on ``<phpunit>``
      - ``80``
    * - ``--diff-context <n>``
      - :ref:`diffContext <appendixes.xml-configuration-file.phpunit.diffContext>` attribute on ``<phpunit>``
      - ``3``
    * - ``--stderr``
      - :ref:`stderr <appendixes.xml-configuration-file.phpunit.stderr>` attribute on ``<phpunit>``
      - ``false``
    * - ``--reverse-list``
      - :ref:`reverseDefectList <appendixes.xml-configuration-file.phpunit.reverseDefectList>` attribute on ``<phpunit>``
      - ``false``
    * - ``--testdox``
      - :ref:`testdox <appendixes.xml-configuration-file.phpunit.testdox>` attribute on ``<phpunit>``
      - ``false``
    * - ``--testdox-summary``
      - :ref:`testdoxSummary <appendixes.xml-configuration-file.phpunit.testdoxSummary>` attribute on ``<phpunit>``
      - ``false``
    * - ``--display-all-issues``
      - :ref:`displayDetailsOnAllIssues <appendixes.xml-configuration-file.phpunit.displayDetailsOnAllIssues>` attribute on ``<phpunit>``
      - ``false``
    * - ``--display-incomplete``
      - :ref:`displayDetailsOnIncompleteTests <appendixes.xml-configuration-file.phpunit.displayDetailsOnIncompleteTests>` attribute on ``<phpunit>``
      - ``false``
    * - ``--display-skipped``
      - :ref:`displayDetailsOnSkippedTests <appendixes.xml-configuration-file.phpunit.displayDetailsOnSkippedTests>` attribute on ``<phpunit>``
      - ``false``
    * - ``--display-deprecations``
      - :ref:`displayDetailsOnTestsThatTriggerDeprecations <appendixes.xml-configuration-file.phpunit.displayDetailsOnTestsThatTriggerDeprecations>` attribute on ``<phpunit>``
      - ``false``
    * - ``--display-phpunit-deprecations``
      - :ref:`displayDetailsOnPhpunitDeprecations <appendixes.xml-configuration-file.phpunit.displayDetailsOnPhpunitDeprecations>` attribute on ``<phpunit>``
      - ``false``
    * - ``--display-phpunit-notices``
      - :ref:`displayDetailsOnPhpunitNotices <appendixes.xml-configuration-file.phpunit.displayDetailsOnPhpunitNotices>` attribute on ``<phpunit>``
      - ``false``
    * - ``--display-errors``
      - :ref:`displayDetailsOnTestsThatTriggerErrors <appendixes.xml-configuration-file.phpunit.displayDetailsOnTestsThatTriggerErrors>` attribute on ``<phpunit>``
      - ``false``
    * - ``--display-notices``
      - :ref:`displayDetailsOnTestsThatTriggerNotices <appendixes.xml-configuration-file.phpunit.displayDetailsOnTestsThatTriggerNotices>` attribute on ``<phpunit>``
      - ``false``
    * - ``--display-warnings``
      - :ref:`displayDetailsOnTestsThatTriggerWarnings <appendixes.xml-configuration-file.phpunit.displayDetailsOnTestsThatTriggerWarnings>` attribute on ``<phpunit>``
      - ``false``
    * - ``--triggering-tests-limit <n>``
      - :ref:`triggeringTestsLimit <appendixes.xml-configuration-file.phpunit.triggeringTestsLimit>` attribute on ``<phpunit>``
      - ``0``
    * - ``--display-property-statistics``
      - :ref:`displayPropertyStatistics <appendixes.xml-configuration-file.phpunit.displayPropertyStatistics>` attribute on ``<phpunit>``
      - ``false``


.. _appendixes.configuration.logging:

Logging
=======

.. list-table::
    :header-rows: 1
    :widths: 35 40 25

    * - CLI option
      - XML setting
      - Default
    * - ``--log-json <file>``
      - :ref:`\<json outputFile\> <appendixes.xml-configuration-file.logging.json>` under ``<logging>``
      - —
    * - ``--log-junit <file>``
      - :ref:`\<junit outputFile\> <appendixes.xml-configuration-file.logging.junit>` under ``<logging>``
      - —
    * - ``--log-otr <file>``
      - ``<otr outputFile>`` under ``<logging>``
      - —
    * - ``--include-git-information``
      - ``includeGitInformation`` attribute on ``<logging><otr>``
      - ``false``
    * - ``--log-teamcity <file>``
      - :ref:`\<teamcity outputFile\> <appendixes.xml-configuration-file.logging.teamcity>` under ``<logging>``
      - —
    * - ``--testdox-html <file>``
      - :ref:`\<testdoxHtml outputFile\> <appendixes.xml-configuration-file.logging.testdoxHtml>` under ``<logging>``
      - —
    * - ``--testdox-text <file>``
      - :ref:`\<testdoxText outputFile\> <appendixes.xml-configuration-file.logging.testdoxText>` under ``<logging>``
      - —


.. _appendixes.configuration.code-coverage:

Code Coverage
=============

.. list-table::
    :header-rows: 1
    :widths: 35 40 25

    * - CLI option
      - XML setting
      - Default
    * - ``--branch-coverage``
      - :ref:`branchCoverage <appendixes.xml-configuration-file.coverage>` attribute on ``<coverage>``
      - ``false``
    * - ``--path-coverage``
      - :ref:`pathCoverage <appendixes.xml-configuration-file.coverage>` attribute on ``<coverage>``
      - ``false``
    * - ``--disable-coverage-ignore``
      - :ref:`disableCodeCoverageIgnore <appendixes.xml-configuration-file.coverage>` attribute on ``<coverage>``
      - ``false``
    * - ``--coverage-clover <file>``
      - :ref:`\<clover outputFile\> <appendixes.xml-configuration-file.coverage.report.clover>` under ``<coverage><report>``
      - —
    * - ``--coverage-openclover <file>``
      - ``<openclover outputFile>`` under ``<coverage><report>``
      - —
    * - ``--coverage-cobertura <file>``
      - :ref:`\<cobertura outputFile\> <appendixes.xml-configuration-file.coverage.report.cobertura>` under ``<coverage><report>``
      - —
    * - ``--coverage-crap4j <file>``
      - :ref:`\<crap4j outputFile\> <appendixes.xml-configuration-file.coverage.report.crap4j>` under ``<coverage><report>``
      - —
    * - ``--coverage-html <dir>``
      - :ref:`\<html outputDirectory\> <appendixes.xml-configuration-file.coverage.report.html>` under ``<coverage><report>``
      - —
    * - ``--without-class-view``
      - ``classView`` attribute on ``<coverage><report><html>`` (inverted)
      - ``true``
    * - ``--without-file-view``
      - ``fileView`` attribute on ``<coverage><report><html>`` (inverted)
      - ``true``
    * - ``--coverage-jsonl <dir>``
      - :ref:`\<jsonl outputDirectory\> <appendixes.xml-configuration-file.coverage.report.jsonl>` under ``<coverage><report>``
      - —
    * - ``--gaps-only``
      - ``gapsOnly`` attribute on ``<coverage><report><jsonl>``
      - ``false``
    * - ``--coverage-php <file>``
      - :ref:`\<php outputFile\> <appendixes.xml-configuration-file.coverage.report.php>` under ``<coverage><report>``
      - —
    * - ``--coverage-text[=<file>]``
      - :ref:`\<text outputFile\> <appendixes.xml-configuration-file.coverage.report.text>` under ``<coverage><report>``
      - —
    * - ``--only-summary-for-coverage-text``
      - ``showOnlySummary`` attribute on ``<coverage><report><text>``
      - ``false``
    * - ``--show-uncovered-for-coverage-text``
      - ``showUncoveredFiles`` attribute on ``<coverage><report><text>``
      - ``false``
    * - ``--coverage-xml <dir>``
      - :ref:`\<xml outputDirectory\> <appendixes.xml-configuration-file.coverage.report.xml>` under ``<coverage><report>``
      - —
    * - ``--exclude-source-from-xml-coverage``
      - ``includeSource`` attribute on ``<coverage><report><xml>`` (inverted)
      - ``true``


.. _appendixes.configuration.cli-only:

CLI-only Options
================

The following CLI options have no XML counterpart. They either control the current invocation of the test runner, perform one-shot operations, or suppress parts of the XML configuration.

Configuration selection and one-shot operations:

- ``-c``, ``--configuration <file>``
- ``--no-configuration``
- ``--no-extensions``
- ``--no-coverage``
- ``--no-logging``
- ``--generate-configuration``
- ``--migrate-configuration``
- ``--validate-configuration``
- ``--show-effective-configuration``
- ``--generate-baseline <file>``
- ``--ignore-baseline``
- ``--warm-coverage-cache``

Test selection and filtering:

- ``--all``
- ``--testsuite <name>`` (also overrides the XML ``defaultTestSuite`` attribute; see above)
- ``--exclude-testsuite <name>``
- ``--filter <pattern>``
- ``--exclude-filter <pattern>``
- ``--covers <name>``
- ``--uses <name>``
- ``--requires-php-extension <name>``
- ``--test-suffix <suffix>``

Introspection:

- ``--list-suites``
- ``--list-groups``
- ``--list-tests``
- ``--list-test-files``
- ``--list-tests-xml <file>``

Alternative output and event streaming:

- ``--debug``
- ``--with-telemetry``
- ``--json``
- ``--details-limit <n>``
- ``--teamcity``
- ``--log-events-text <file>``
- ``--no-output``
- ``--no-progress``
- ``--no-results``

Test execution:

- ``--parallel <n>``
- ``--timeout <sec>``

Code coverage:

- ``--coverage-filter <dir>``

Miscellaneous:

- ``--random-seed <N>``
- ``--random-seed-from-git-commit``
- ``-h``, ``--help``
- ``--version``
- ``--atleast-version <min>``
- ``--check-version``
- ``--check-php-configuration``


.. _appendixes.configuration.xml-only:

XML-only Settings
=================

The following XML configuration settings have no CLI counterpart and can only be changed by editing the configuration file.

On the ``<phpunit>`` element:

- :ref:`controlGarbageCollector <appendixes.xml-configuration-file.phpunit.controlGarbageCollector>` (default: ``false``)
- :ref:`numberOfTestsBeforeGarbageCollection <appendixes.xml-configuration-file.phpunit.numberOfTestsBeforeGarbageCollection>` (default: ``100``)
- :ref:`requireCoverageMetadata <appendixes.xml-configuration-file.phpunit.requireCoverageMetadata>` (default: ``false``)
- :ref:`requireCoverageMetadataOnSmallTests <appendixes.xml-configuration-file.phpunit.requireCoverageMetadataOnSmallTests>` (default: the value of ``requireCoverageMetadata``)
- :ref:`requireCoverageMetadataOnMediumTests <appendixes.xml-configuration-file.phpunit.requireCoverageMetadataOnMediumTests>` (default: the value of ``requireCoverageMetadata``)
- :ref:`requireCoverageMetadataOnLargeTests <appendixes.xml-configuration-file.phpunit.requireCoverageMetadataOnLargeTests>` (default: the value of ``requireCoverageMetadata``)
- :ref:`timeoutForSmallTests <appendixes.xml-configuration-file.phpunit.timeoutForSmallTests>` (default: ``1``)
- :ref:`timeoutForMediumTests <appendixes.xml-configuration-file.phpunit.timeoutForMediumTests>` (default: ``10``)
- :ref:`timeoutForLargeTests <appendixes.xml-configuration-file.phpunit.timeoutForLargeTests>` (default: ``60``)
- :ref:`shortenArraysForExportThreshold <appendixes.xml-configuration-file.phpunit.shortenArraysForExportThreshold>`

Test suite definition:

- The :ref:`\<testsuites\> <appendixes.xml-configuration-file.testsuites>` element and its children

Source code configuration:

- The :ref:`\<source\> <appendixes.xml-configuration-file.source>` element and all of its attributes and children

Property-based testing:

- :ref:`examplesCheckedUntilHealthIsAssumed <appendixes.xml-configuration-file.propertyBasedTesting.examplesCheckedUntilHealthIsAssumed>` attribute on ``<propertyBasedTesting>`` (default: ``10``)
- :ref:`maximumRejectedExamplesUntilHealthIsAssumed <appendixes.xml-configuration-file.propertyBasedTesting.maximumRejectedExamplesUntilHealthIsAssumed>` attribute on ``<propertyBasedTesting>`` (default: ``50``)
- :ref:`maximumTooLargeExamplesUntilHealthIsAssumed <appendixes.xml-configuration-file.propertyBasedTesting.maximumTooLargeExamplesUntilHealthIsAssumed>` attribute on ``<propertyBasedTesting>`` (default: ``20``)

Code coverage:

- :ref:`includeUncoveredFiles <appendixes.xml-configuration-file.coverage>` attribute on ``<coverage>`` (default: ``true``)
- :ref:`ignoreDeprecatedCodeUnits <appendixes.xml-configuration-file.coverage>` attribute on ``<coverage>`` (default: ``false``)
- :ref:`\<html\> <appendixes.xml-configuration-file.coverage.report.html>` color and bound attributes (``lowUpperBound``, ``highLowerBound``, ``colorSuccessLow``, ``colorSuccessMedium``, ``colorSuccessHigh``, ``colorSuccessBar``, ``colorWarning``, ``colorWarningBar``, ``colorDanger``, ``colorDangerBar``, ``colorBreadcrumbs``, their ``*Dark`` variants, and ``customCssFile``)
- ``threshold`` attribute on ``<coverage><report><crap4j>`` (default: ``30``)

PHP environment:

- :ref:`\<const\> <appendixes.xml-configuration-file.php.const>` under ``<php>``
- :ref:`\<var\> <appendixes.xml-configuration-file.php.var>` under ``<php>``
- :ref:`\<env\> <appendixes.xml-configuration-file.php.env>` under ``<php>``
- :ref:`\<get\> <appendixes.xml-configuration-file.php.get>` under ``<php>``
- :ref:`\<post\> <appendixes.xml-configuration-file.php.post>` under ``<php>``
- :ref:`\<cookie\> <appendixes.xml-configuration-file.php.cookie>` under ``<php>``
- :ref:`\<server\> <appendixes.xml-configuration-file.php.server>` under ``<php>``
- :ref:`\<files\> <appendixes.xml-configuration-file.php.files>` under ``<php>``
- :ref:`\<request\> <appendixes.xml-configuration-file.php.request>` under ``<php>``

Extensions:

- :ref:`\<parameter\> <appendixes.xml-configuration-file.extensions.extension.arguments>` elements under ``<extensions><bootstrap>``
