

.. _textui:

****************************
The Command-Line Test Runner
****************************

The PHPUnit command-line test runner can be invoked through the
:file:`phpunit` command. The following code shows how to run
tests with the PHPUnit command-line test runner:

.. parsed-literal::

    ./tools/phpunit tests/ArrayTest.php
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.2.2

    ..                                                                  2 / 2 (100%)

    Time: 00:00.077, Memory: 10.00 MB

    OK (2 tests, 2 assertions)

When invoked as shown above, the PHPUnit command-line test runner will look for a
:file:`ArrayTest.php` source code file in the current working directory, load it,
and expect to find an ``ArrayTest`` test case class. It will then run the tests
found in that class.

Outcome and Issues
==================

PHPUnit separates the *outcome* (errored, failed, incomplete, skipped, or passed) of a test
from the *issues* (considered risky, triggered a warning, ...) of a test.

With regard to outcome, PHPUnit distinguishes between *failures* and *errors*. A test fails
when an assertion failed. This is different from an unexpected exception or a PHP error that
occur while a test is running. When this happens, the test errors.

Errors tend to be easier to fix than failures. If you have a big list of problems, it is
best to tackle the errors first and see if you have any failures left when they are all
fixed.

Output
======

The default output of PHPUnit's test runner consists of up to four sections.

Versions and Configuration
--------------------------

This section contains information about the PHPUnit version, PHP version, and PHPUnit's XML
configuration file.

This section can be disabled using the ``--no-output`` CLI option.

Progress
--------

This section is printed to indicate progress while the tests are being run:

For each test run, the PHPUnit command-line tool prints one character to
indicate progress:

``.``

    Printed when a successful test has no issues

``F``

    Printed when an assertion fails while running the test method

``E``

    Printed when an error occurs while running the test method

``W``

    Printed when the test triggered a warning

``R``

    Printed when the test has been considered risky (see :ref:`risky-tests`)

``D``

    Printed when the test triggered a deprecation

``N``

    Printed when the test triggered a notice

``I``

    Printed when the test is marked as incomplete (see :ref:`writing-tests-for-phpunit.incomplete-tests`)

``S``

    Printed when the test was skipped (see :ref:`writing-tests-for-phpunit.skipping-tests`)

This section can be disabled using the ``--no-progress`` and ``--no-output`` CLI options.

Test Results
------------

This section contains information about errors, failures, skipped tests,
incomplete tests, and issues. By default, only information about errors and failures
is printed.

This section is only printed when there are errors, failures, or issues to report.
It can be disabled using the ``--no-results`` and ``--no-output`` CLI options.

Summary
-------

This section contains a summary of the test suite execution.

- When no test was run then the summary will be ``No tests executed!``
- When no test errored or failed, no test was skipped, and there were no issues then the summary will be ``OK``
- When a test errored then the summary will be ``ERRORS!``
- When a test failed and no test errored then the summary will be ``FAILURES!``
- When no test errored or failed, but there were issues, then the summary will be ``OK, but there were issues!``
- When no test errored or failed and there were no issues, but a test was skipped, then the summary will be ``OK, but some tests were skipped!``

.. admonition:: ``--fail-on-*``

   Please note that if you use CLI options such as ``--fail-on-deprecation``, for example,
   or their XML configuration counterparts, then this only affects the test runner's shell
   exit code. It does not have an effect on whether or not ``OK`` will be printed in the
   output's summary section.

This section can be disabled using the ``--no-output`` CLI option.

.. _textui.command-line-options:

Command-Line Options
====================

Configuration
-------------

``--bootstrap <file>``

    Configures a PHP script that is included before the tests run. For common use cases, this script
    should not do more than register an autoloader so that PHP can find the tested units of code.

``-c|--configuration <file>``

    Configure PHPUnit's test runner using an XML configuration file. This is not required when the
    configuration file that is to be used is located in the current working directory and is named
    :file:`phpunit.xml`, :file:`phpunit.dist.xml`, or :file:`phpunit.xml.dist`.

``--no-configuration``

    Do not use an XML configuration named :file:`phpunit.xml`, :file:`phpunit.dist.xml`, or
    :file:`phpunit.xml.dist` that is located in the current working directory.

``--no-extensions``

    Do not load PHPUnit test runner extensions from PHP archives (PHARs) from a directory that is
    configured in the XML configuration file. Do not bootstrap PHPUnit test runner extensions that
    are configured in the XML configuration file.

``--include-path <path(s)>``

    Prepend PHP's ``include_path`` with given path(s).

``-d <key[=value]>``

    Set a PHP configuration setting (php.ini) using ``ini_set()``.

.. admonition:: Note

   Because the ``-d`` CLI option uses ``ini_set()`` internally, it can only be used for PHP configuration
   settings that can be changed at runtime. PHP configuration settings that can only be set in a
   configuration file (``php.ini``, for instance) or on the command line (using PHP's ``-d`` option) cannot
   be set using the ``-d`` CLI option.

``--cache-directory <dir>``

    Configure a directory where the PHPUnit test runner stores data between test suite
    runs. The following data is stored in this directory:

    - ``test-results``: Results of the previous test suite run (used for reordering tests based on previous defects or duration with the ``--order-by`` option, for instance; see :ref:`appendixes.configuration.phpunit.cacheResult`)
    - ``code-coverage``: Results of static analysis of tested code and test code (only written when code coverage reporting is requested; significantly improves performance of code coverage analysis on subsequent runs)

``--generate-configuration``

    Generate an XML configuration file with best practice defaults.

``--migrate-configuration``

    Migrate an XML configuration file from a previous version's format to the current format.

.. _textui.command-line-options.selection:

Selection
---------

``--list-suites``

    List available test suites as defined in the XML configuration file. See
    :ref:`organizing-tests.xml-configuration` for an example.

``--testsuite <name>``

    Only run tests from the specified list of comma-separated test suites that are
    defined in the XML configuration file. See :ref:`organizing-tests.xml-configuration`
    for an example.

``--exclude-testsuite <name>``

    Run all tests except for those from the specified list of comma-separated test suites
    that are defined in the XML configuration file.

``--list-groups``

    List available test groups. Tests can be put into multiple test groups using the attributes
    ``PHPUnit\Framework\Attributes\Group``, ``PHPUnit\Framework\Attributes\Small``,
    ``PHPUnit\Framework\Attributes\Medium``, ``PHPUnit\Framework\Attributes\Large``, and
    ``PHPUnit\Framework\Attributes\Ticket``.

``--group <name>``

    Run only the tests from the specified group. The ``--group`` option can be used multiple
    times to select multiple groups for test execution.

.. admonition:: Deprecation: Comma-Separated Values

   Using comma-separated values with ``--group`` (for example ``--group foo,bar``) is
   deprecated and will no longer work in PHPUnit 12. Use ``--group foo --group bar`` instead.

``--exclude-group <name>``

    Run all tests, except for tests from the specified group. The ``--exclude-group`` option
    can be used multiple times to exclude multiple groups from test execution.

.. admonition:: Deprecation: Comma-Separated Values

   Using comma-separated values with ``--exclude-group`` is deprecated and will no longer
   work in PHPUnit 12. Use ``--exclude-group foo --exclude-group bar`` instead.

``--covers <name>``

    Only run tests that intend to cover ``<name>`` and use code coverage metadata such as
    ``PHPUnit\Framework\Attributes\CoversClass`` to document this. The ``--covers`` option
    can be used multiple times.

.. admonition:: Deprecation: Comma-Separated Values

   Using comma-separated values with ``--covers`` is deprecated and will no longer work in
   PHPUnit 12. Use ``--covers Foo --covers Bar`` instead.

``--uses <name>``

    Only run tests that intend to use ``<name>`` and use code coverage metadata such as
    ``PHPUnit\Framework\Attributes\UsesClass`` to document this. The ``--uses`` option can
    be used multiple times.

.. admonition:: Deprecation: Comma-Separated Values

   Using comma-separated values with ``--uses`` is deprecated and will no longer work in
   PHPUnit 12. Use ``--uses Foo --uses Bar`` instead.

``--requires-php-extension <name>``

    Only run tests that require PHP extension ``<name>``.

``--list-tests``

    Print a list of tests.

``--list-tests-xml <file>``

    Write a list of tests in XML format to a file.

``--filter <pattern>``

    Filter which tests to run using pattern matching on the test name.
    ``--filter <pattern>`` may be used multiple times and then combines the individual
    filters into a single filter using a *logical and*.

``--test-suffix <suffix>``

    Only search for tests in files with the specified suffix. Default suffixes: ``Test.php``
    and ``.phpt``. The ``--test-suffix`` option can be used multiple times.

.. admonition:: Deprecation: Comma-Separated Values

   Using comma-separated values with ``--test-suffix`` is deprecated and will no longer work
   in PHPUnit 12. Use ``--test-suffix Test.php --test-suffix .phpt`` instead.


Execution
---------

Isolation
^^^^^^^^^

``--process-isolation``

    Run each test in a separate PHP process.

``--globals-backup``

    Backup global and super-global variables before each test, restore them after each test.

``--static-backup``

    Backup static properties of classes before each test, restore them after each test.


Risky Tests
^^^^^^^^^^^

``--strict-coverage``

    Be strict about code coverage metadata. See :ref:`risky-tests.unintentionally-covered-code`
    for more details.

``--strict-global-state``

    Be strict about changes to global state. See :ref:`risky-tests.global-state-manipulation`
    for more details.

``--disallow-test-output``

    Be strict about output during tests. See :ref:`risky-tests.output-during-test-execution`
    for more details.

``--enforce-time-limit``

    Enforce time limit based on test size. See :ref:`risky-tests.test-execution-timeout`
    for more details.

``--default-time-limit <sec>``

    Timeout in seconds for tests that have no declared size. See :ref:`risky-tests.test-execution-timeout`
    for more details.

``--dont-report-useless-tests``

    Do not report tests that do not test anything. See :ref:`risky-tests.useless-tests`
    for more details on the default behaviour.


Automatically stop when ...
^^^^^^^^^^^^^^^^^^^^^^^^^^^

``--stop-on-defect``

    Stop execution upon first that errored, failed, that triggered a warning, or that
    was considered risky.

``--stop-on-error``

    Stop execution upon first that errored.

``--stop-on-failure``

    Stop execution upon first that failed.

``--stop-on-warning``

    Stop execution upon first that triggered a warning.

``--stop-on-risky``

    Stop execution upon first that was considered risky.

``--stop-on-deprecation``

    Stop execution upon first that triggered a deprecation
    (``E_DEPRECATED``, ``E_USER_DEPRECATED``, or PHPUnit deprecation).

``--stop-on-notice``

    Stop execution upon first that triggered a notice (``E_STRICT``,
    ``E_NOTICE``, or ``E_USER_NOTICE``).

``--stop-on-skipped``

    Stop execution upon first that was skipped.

``--stop-on-incomplete``

    Stop execution upon first that was marked as incomplete.


Exit with error code when ...
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

``--fail-on-warning``

    Exit with a shell exit code that signals failure even when all tests passed
    but at least one test triggered a warning.

``--fail-on-risky``

    Exit with a shell exit code that signals failure even when all tests passed
    but at least one test was considered risky.

``--fail-on-deprecation``

    Exit with a shell exit code that signals failure even when all tests passed
    but at least one test triggered a deprecation (``E_DEPRECATED`` or ``E_USER_DEPRECATED``).

``--fail-on-phpunit-deprecation``

    Exit with a shell exit code that signals failure even when all tests passed
    but at least one PHPUnit deprecation was triggered.

``--fail-on-notice``

    Exit with a shell exit code that signals failure even when all tests passed
    but at least one test triggered a notice (``E_STRICT``, ``E_NOTICE``, or
    ``E_USER_NOTICE``).

``--fail-on-incomplete``

    Exit with a shell exit code that signals failure even when all tests passed
    but at least one test was marked as incomplete.

``--fail-on-skipped``

    Exit with a shell exit code that signals failure even when all tests passed
    but at least one test was skipped.

``--fail-on-phpunit-warning``

    Exit with a shell exit code that signals failure even when all tests passed
    but at least one PHPUnit warning was triggered.

``--fail-on-empty-test-suite``

    Exit with a shell exit code that signals failure when the configured test
    suite is empty.

``--fail-on-all-issues``

    Exit with a shell exit code that signals failure when at least one issue
    was triggered. This is equivalent to using all of the ``--fail-on-*``
    options listed above.

The fine-grained ``--fail-on-*`` options listed above have ``--do-not-fail-on-*``
counterparts: ``--do-not-fail-on-warning``, ``--do-not-fail-on-risky``,
``--do-not-fail-on-deprecation``, ``--do-not-fail-on-phpunit-deprecation``,
``--do-not-fail-on-notice``, ``--do-not-fail-on-incomplete``,
``--do-not-fail-on-skipped``, ``--do-not-fail-on-phpunit-warning``, and
``--do-not-fail-on-empty-test-suite``.

A ``--do-not-fail-on-*`` option disables failing on the respective issue type.
It takes precedence over ``--fail-on-all-issues``, over the corresponding
``--fail-on-*`` option, and over the corresponding ``failOnAllIssues`` and
``failOn*`` attributes of the XML configuration file
(see :ref:`appendixes.configuration.phpunit.failOnAllIssues`).
The ``--do-not-fail-on-*`` options are therefore the only way to not fail on
a specific issue type when ``failOnAllIssues="true"`` is configured.


Test Result Cache
^^^^^^^^^^^^^^^^^

``--cache-result``

    Write test results to the ``test-results`` cache file. This is required for
    reordering tests based on previous defects or duration, for instance. See
    :ref:`appendixes.configuration.phpunit.cacheResult`.

``--do-not-cache-result``

    Do not write test results to the ``test-results`` cache file.


Test Order
^^^^^^^^^^

``--order-by <order>``

    Reorder tests using ``<order>`` strategy before running them. ``<order>`` can be a
    comma-separated list of ``default``, ``defects``, ``depends``, ``duration``,
    ``no-depends``, ``random``, ``reverse``, and ``size``.

``--random-order-seed <N>``

    Use the specified random seed when running tests in random order.


Reporting
---------

Console
^^^^^^^

``--colors <flag>``

    Use colors in output (``never``, ``auto``, or ``always``)

``--columns <n>``

    Number of columns to use for progress output.

``--columns max``

    Use maximum number of columns for progress output.

``--stderr``

    Write to `php://stderr` instead of `php://stdout`.


Progress and Result Printing
^^^^^^^^^^^^^^^^^^^^^^^^^^^^

``--no-progress``

    Disable output of test execution progress.

``--no-results``

    Disable output of test results.

``--no-output``

    Disable all output.

Details about Issues
^^^^^^^^^^^^^^^^^^^^

``--display-incomplete``

    Display details for incomplete tests.

``--display-skipped``

    Display details for skipped tests.

``--display-deprecations``

    Display details for deprecations triggered by tests.

``--display-phpunit-deprecations``

    Display details for PHPUnit deprecations.

``--display-errors``

    Display details for errors triggered by tests.

``--display-notices``

    Display details for notices triggered by tests.

``--display-warnings``

    Display details for warnings triggered by tests.

``--display-all-issues``

    Display details for all issues.

.. admonition:: Backward Compatibility

   Please note that if you use ``--display-all-issues`` then you opt in to
   printing additional issues in later versions of PHPUnit that will be put
   under the control of this CLI option. This is not considered to be a break of
   backward compatibility and rather the expected behaviour of this CLI option.

``--reverse-list``

    Print defects in reverse order.

Alternative Output
^^^^^^^^^^^^^^^^^^

``--teamcity``

    Replace default progress and result output with TeamCity format.

``--testdox``

    Replace default result output with TestDox format.

``--testdox-summary``

    Repeat TestDox output for non-successful tests after the regular TestDox output.
    This only has an effect when the ``--testdox`` option (see above) is also used.

Logging
-------

``--log-junit <file>``

    Write test results in JUnit XML format to file.

``--log-teamcity <file>``

    Write test results in TeamCity format to file.

``--testdox-html <file>``

    Write test results in TestDox format (HTML) to file.

``--testdox-text <file>``

    Write test results in TestDox format (plain text) to file.

``--log-events-text <file>``

    Stream events as plain text to file.

``--log-events-verbose-text <file>``

    Stream events as plain text (with telemetry information) to file.

``--no-logging``

    Ignore logging configured in the XML configuration file.


Code Coverage
^^^^^^^^^^^^^

``--coverage-clover <file>``

    Write code coverage report in Clover XML format to file.

``--coverage-cobertura <file>``

    Write code coverage report in Cobertura XML format to file.

``--coverage-crap4j <file>``

    Write code coverage report in Crap4J XML format to file.

``--coverage-html <dir>``

    Write code coverage report in HTML format to directory.

``--coverage-php <file>``

    Write serialized code coverage data to file.

``--coverage-text=<file>``

    Write code coverage report in text format to file (default: ``php://stdout``).

``--coverage-xml <dir>``

    Write code coverage report in XML format to directory.

``--warm-coverage-cache``

    Perform static analysis of tested code and test code ahead of time and store the result
    in the ``code-coverage`` cache directory. Without this option, the static analysis that
    is needed for code coverage reporting is performed on the fly during the test suite run
    and the result is then stored in the cache.

``--coverage-filter <dir>``

    Include ``<dir>`` in code coverage reporting.

``--path-coverage``

    Report path coverage in addition to line coverage.

``--disable-coverage-ignore``

    Disable metadata for ignoring code coverage.

``--no-coverage``

    Ignore code coverage reporting configured in the XML configuration file.


Miscellaneous
^^^^^^^^^^^^^

``-h|--help``

    Prints usage information.

``--version``

    Prints the version and exits.

``--atleast-version <min>``

    Checks that version is greater than ``<min>`` and exits.

``--check-version``

    Check whether PHPUnit is the latest version and exits.

``--check-php-configuration``

    Checks whether PHP is :ref:`configured for development <installation.configuring-php-for-development>` and exits.
