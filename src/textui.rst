

.. _textui:

****************************
The Command-Line Test Runner
****************************

The PHPUnit command-line test runner can be invoked through the :file:`phpunit` command.


.. _textui.running-tests:

Running tests
=============

The most common way to run tests is with a :file:`phpunit.xml` configuration file (see :ref:`organizing-tests.xml-configuration`). When a configuration file is present in the current working directory, simply running :file:`phpunit` without any arguments will execute all configured test suites:

.. parsed-literal::

    $ ./tools/phpunit
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.3
    Configuration: /path/to/project/phpunit.xml

    ..                                                                  2 / 2 (100%)

    Time: 00:00.077, Memory: 10.00 MB

    OK (2 tests, 2 assertions)

You can also run the tests of a specific test source file by passing its path as an argument:

.. parsed-literal::

    $ ./tools/phpunit tests/ExampleTest.php
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.3

    ..                                                                  2 / 2 (100%)

    Time: 00:00.077, Memory: 10.00 MB

    OK (2 tests, 2 assertions)

When invoked as shown above, the PHPUnit command-line test runner will look for a :file:`ExampleTest.php` source code file in the current working directory, load it, and expect to find an ``ExampleTest`` test case class. It will then run the tests found in that class.


.. _textui.running-tests.phpt:

PHPT tests
----------

In addition to test classes, PHPUnit's test runner can also execute `PHPT <https://qa.php.net/phpt_details.php>`_ tests.
PHPT is a simple test format used by the PHP project itself.
Files with the ``.phpt`` suffix are automatically discovered by the test runner (see the ``--test-suffix`` option in :ref:`appendixes.cli-options.selection`).

This can be useful, for instance, for end-to-end tests of CLI tools or for getting basic regression tests in place for legacy codebases.


.. _textui.selecting-tests:

Selecting tests
===============

PHPUnit provides several command-line options for selecting which tests to run.


.. _textui.selecting-tests.filter:

Filtering by test name
----------------------

The ``--filter`` option selects tests whose name matches a pattern:

.. parsed-literal::

    $ ./tools/phpunit --filter testDoesSomething
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.3
    Configuration: /path/to/project/phpunit.xml

    .                                                                   1 / 1 (100%)

    Time: 00:00.077, Memory: 10.00 MB

    OK (1 test, 1 assertion)

The pattern is matched against the full test name, which has one of these forms:

.. parsed-literal::

    Fully\\Qualified\\ClassName::testMethodName
    Fully\\Qualified\\ClassName::testMethodName with data set #0
    Fully\\Qualified\\ClassName::testMethodName with data set "named set"

Matching is a partial match (the pattern does not need to cover the entire name) and *not* anchored. For example, ``--filter testAdd`` also matches a test named ``testAddress``.

PHPT tests (see :ref:`textui.running-tests.phpt`) are never selected by ``--filter``.

The ``--exclude-filter`` option accepts the same pattern syntax described below and removes matching tests from the run. It can be combined with ``--filter``.


.. _textui.selecting-tests.filter.shortcuts:

Shortcut syntax
^^^^^^^^^^^^^^^

For common cases you do not need to write a regular expression. The following shortcut forms are recognized and translated into an appropriate pattern internally:

``testMethodName``
    Selects all tests whose name contains ``testMethodName``.

``ClassName::testMethodName``
    Selects a specific test method in a specific class.

``testMethodName#3``
    Selects the test method together with data set ``#3`` (a numeric data set key).

``testMethodName#1-3``
    Selects the test method together with numeric data sets in the inclusive range ``1`` to ``3``.

``#1-3``
    Selects numeric data sets in the inclusive range ``1`` to ``3`` across all test methods.

``testMethodName@one plus one``
    Selects the test method together with the named data set ``"one plus one"``. Quote the argument so the shell preserves spaces.

``testMethodName@one.*``
    Selects the test method together with any named data set that matches the regular expression ``one.*``.

When the shortcut form is used, matching is **case-insensitive**.


.. _textui.selecting-tests.filter.regex:

Regular expression syntax
^^^^^^^^^^^^^^^^^^^^^^^^^

If the pattern begins with a non-alphanumeric character and is a valid `PCRE regular expression <https://www.php.net/manual/en/book.pcre.php>`_, it is used verbatim (including its delimiters and modifiers). This form is useful when the shortcut syntax is not expressive enough, or when you need case-sensitive matching:

.. parsed-literal::

    $ ./tools/phpunit --filter '/^App\\\\Domain\\\\.*Test::test/'

.. admonition:: Caution

    Fully-qualified class names contain backslashes, and backslashes are special in regular expressions. If you want to use ``--filter`` with a fully-qualified class name, either escape every backslash (``App\\\\Domain\\\\FooTest``) or wrap the pattern with explicit delimiters (``/App\\\\Domain\\\\FooTest/``). The filter is *not* passed through ``preg_quote()``, so all regular expression metacharacters remain active.


.. _textui.selecting-tests.testsuite:

Filtering by test suite
-----------------------

When you have multiple test suites defined in your XML configuration file, you can use the ``--testsuite`` option to run only the tests of a specific suite:

.. parsed-literal::

    $ ./tools/phpunit --testsuite unit
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.3
    Configuration: /path/to/project/phpunit.xml

    ...............                                                    15 / 15 (100%)

    Time: 00:00.100, Memory: 10.00 MB

    OK (15 tests, 30 assertions)

The ``--exclude-testsuite`` option excludes a named test suite from the run.

The ``--list-suites`` option prints a list of all test suites defined in the XML configuration file without running any tests.


.. _textui.selecting-tests.group:

Filtering by group
------------------

The ``--group`` option runs only the tests that belong to a specified group. Groups are assigned to tests using the ``#[Group]`` attribute (see :ref:`appendixes.attributes.Group`).

The ``--exclude-group`` option excludes tests belonging to a specified group.


.. _textui.selecting-tests.covers:

Filtering by covered unit
--------------------------

The ``--covers`` option runs only tests that declare they intend to cover a specified class or function. The ``--uses`` option runs only tests that declare they intend to use a specified class or function.


.. _textui.selecting-tests.listing:

Listing tests
-------------

The ``--list-tests`` option prints a list of all tests that would be executed without actually running them. This is useful for verifying that your selection options are working as expected.

The ``--list-tests-xml`` option writes this list in XML format to a specified file.

See :ref:`appendixes.cli-options.selection` for the complete reference of all test selection options.


.. _textui.outcome-and-issues:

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


.. _textui.output:

Output
======

The default output of PHPUnit's test runner consists of up to four sections.


.. _textui.output.runtime:

Runtime information
-------------------

This section contains information about the PHPUnit version, PHP version, and PHPUnit's XML configuration file.

This section can be disabled using the ``--no-output`` CLI option.


.. _textui.output.progress:

Progress
--------

This section is printed to indicate progress while the tests are being run.

For each test run, the PHPUnit command-line tool prints one character to indicate progress:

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


.. _textui.output.test-results:

Test results
------------

This section contains information about errors, failures, skipped tests, incomplete tests, and issues. By default, only information about errors and failures is printed.

This section is only printed when there are errors, failures, or issues to report. It can be disabled using the ``--no-results`` and ``--no-output`` CLI options.


.. _textui.output.failure-output:

Failure output
^^^^^^^^^^^^^^

Whenever a test fails, PHPUnit tries its best to provide you with as much
context as possible that can help to identify the problem.

.. literalinclude:: examples/textui/ArrayDiffTest.php
   :caption: Output generated when an array comparison fails
   :name: textui.output.failure-output.examples.ArrayDiffTest.php
   :language: php

Running the test shown above yields the output shown below:

.. literalinclude:: examples/textui/ArrayDiffTest.php.out

In this example only one of the array values differs and the other values
are shown to provide context on where the error occurred.

When the generated output would be long to read PHPUnit will split it up
and provide a few lines of context around every difference.

.. literalinclude:: examples/textui/LongArrayDiffTest.php
   :caption: Output when an array comparison of a long array fails
   :name: textui.output.failure-output.examples.LongArrayDiffTest.php
   :language: php

Running the test shown above yields the output shown below:

.. literalinclude:: examples/textui/LongArrayDiffTest.php.out

.. _textui.output.failure-output.edge-cases:

Edge cases
""""""""""

When a comparison fails PHPUnit creates textual representations of the
input values and compares those. Due to that implementation a diff
might show more problems than actually exist.

This only happens when using ``assertEquals()`` or other "weak" comparison
functions on arrays or objects.

.. literalinclude:: examples/textui/ArrayWeakComparisonTest.php
   :caption: Edge case in the diff generation when using weak comparison
   :name: textui.output.failure-output.edge-cases.examples.ArrayWeakComparisonTest.php
   :language: php

Running the test shown above yields the output shown below:

.. literalinclude:: examples/textui/ArrayWeakComparisonTest.php.out

In this example the difference in the first index between
``1`` and ``'1'`` is
reported even though ``assertEquals()`` considers the values as a match.


.. _textui.output.summary:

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


.. _textui.output.alternative-formats:

Alternative output formats
--------------------------

PHPUnit supports alternative output formats that replace the default progress and result output.


.. _textui.output.alternative-formats.testdox:

TestDox
^^^^^^^

The ``--testdox`` option replaces the default result output with TestDox format.
See :ref:`testdox` for details.


.. _textui.output.alternative-formats.debug:

Debug
^^^^^

The ``--debug`` option replaces the default progress and result output with detailed event-by-event information about the test execution process. When combined with ``--with-telemetry``, timing and memory usage information is included.


.. _textui.output.alternative-formats.teamcity:

TeamCity
^^^^^^^^

The ``--teamcity`` option replaces the default progress and result output with TeamCity format. This is used for integration with PhpStorm or TeamCity.


.. _textui.output.controlling:

Controlling output
------------------

The following options control what is displayed in the test results section. By default, only information about errors and failures is printed. Use these options to display additional details:

- ``--display-incomplete`` shows details for incomplete tests
- ``--display-skipped`` shows details for skipped tests
- ``--display-deprecations`` shows details for deprecations triggered by tests
- ``--display-notices`` shows details for notices triggered by tests
- ``--display-warnings`` shows details for warnings triggered by tests
- ``--display-errors`` shows details for errors triggered by tests
- ``--display-all-issues`` enables all of the above

The ``--colors=<flag>`` option controls the use of colors in terminal output. Accepted values are ``never``, ``auto`` (uses colors when the terminal supports it), and ``always``.

The ``--columns`` option controls the width of the progress output. Use ``--columns max`` to use the full terminal width.

The ``--reverse-list`` option prints defects in reverse order, showing the most recently encountered defects first.

See :ref:`appendixes.cli-options.reporting` for the complete reference of all reporting options.


.. _textui.output.interaction:

Interaction between output options
----------------------------------

The options described above fall into two groups:

- ``--no-output``, ``--no-progress``, and ``--no-results`` suppress sections of the **default** output format described in :ref:`textui.output`.
- ``--testdox``, ``--teamcity``, and ``--debug`` select an **alternative** output format that replaces the default progress and result output.

The ``--no-*`` options apply to the default output format only. They do not suppress the output produced by an alternative output format. For example, ``--testdox --no-output`` will still produce TestDox output.

The ``--testdox-html`` and ``--testdox-text`` options are **logging** options (see :ref:`textui.logging`): they write a TestDox-formatted report to a file. They are not intended to replace or augment the console output. Use ``--testdox`` when you want TestDox-formatted output on the console.


.. _textui.exit-codes:

Exit codes
==========

The PHPUnit command-line test runner exits with an exit code that indicates the outcome of the test run. This is particularly important for Continuous Integration (CI) pipelines and scripts that need to act on the result of a test run.

``0``

    All tests passed (no errors, no failures) and the test run is not considered unsuccessful for another reason

``1``

    At least one test failed, or the test run is considered unsuccessful for another reason (see below)

``2``

    At least one test errored

By default, issues such as deprecations, notices, warnings, and risky tests do not affect the exit code. The ``--fail-on-*`` family of options changes this behaviour:

- ``--fail-on-warning`` causes a failure exit code when any test triggers a warning
- ``--fail-on-risky`` causes a failure exit code when any test is considered risky
- ``--fail-on-deprecation`` causes a failure exit code when any test triggers a deprecation
- ``--fail-on-notice`` causes a failure exit code when any test triggers a notice
- ``--fail-on-skipped`` causes a failure exit code when any test is skipped
- ``--fail-on-incomplete`` causes a failure exit code when any test is marked incomplete
- ``--fail-on-empty-test-suite`` causes a failure exit code when no tests were executed
- ``--fail-on-phpunit-deprecation`` causes a failure exit code when PHPUnit triggers a deprecation
- ``--fail-on-phpunit-notice`` causes a failure exit code when PHPUnit triggers a notice
- ``--fail-on-phpunit-warning`` causes a failure exit code when PHPUnit triggers a warning
- ``--fail-on-all-issues`` enables all of the above

Two of these cause a failure exit code by default:

- A warning that is triggered by PHPUnit, for instance about its configuration. Use ``--do-not-fail-on-phpunit-warning`` to change this.
- A test run in which no tests were executed although tests were selected using ``--filter``, ``--exclude-filter``, ``--group``, ``--exclude-group``, ``--testsuite``, or ``--exclude-testsuite``. Use ``--do-not-fail-on-empty-test-suite`` to change this.

These options are commonly used in CI pipelines to enforce strict quality standards:

.. parsed-literal::

    $ ./tools/phpunit --fail-on-deprecation --fail-on-notice --fail-on-warning
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.3
    Configuration: /path/to/project/phpunit.xml

    DW                                                                  2 / 2 (100%)

    Time: 00:00.077, Memory: 10.00 MB

    OK, but there were issues!
    Tests: 2, Assertions: 2, Deprecations: 1, Warnings: 1.

``--fail-on-all-issues`` and its XML configuration file counterpart,
``failOnAllIssues="true"``, take precedence over the fine-grained ``failOn*``
attributes of the XML configuration file: configuring a fine-grained
``failOn*`` attribute to ``false`` has no effect when ``failOnAllIssues``
is configured to ``true``.

The fine-grained ``--fail-on-*`` options have ``--do-not-fail-on-*``
counterparts that can be used to override settings from the XML configuration
file. A ``--do-not-fail-on-*`` option disables failing on the respective issue
type and takes precedence over all ``--fail-on-*`` options and
``failOn*`` attributes, including ``--fail-on-all-issues`` and
``failOnAllIssues="true"``. The ``--do-not-fail-on-*`` options are therefore
the only way to not fail on a specific issue type when
``failOnAllIssues="true"`` is configured.

See :ref:`appendixes.cli-options.execution` for the complete reference.


.. _textui.stopping-early:

Stopping early
==============

When a test suite is large, it can be useful to stop execution as soon as a problem is encountered instead of waiting for the entire suite to finish.

The ``--stop-on-*`` family of options controls this:

- ``--stop-on-defect`` stops after the first error, failure, warning, or risky test
- ``--stop-on-error`` stops after the first error
- ``--stop-on-failure`` stops after the first failure
- ``--stop-on-warning`` stops after the first warning
- ``--stop-on-risky`` stops after the first risky test
- ``--stop-on-deprecation`` stops after the first deprecation
- ``--stop-on-notice`` stops after the first notice
- ``--stop-on-skipped`` stops after the first skipped test
- ``--stop-on-incomplete`` stops after the first incomplete test

See :ref:`appendixes.cli-options.execution` for the complete reference.


.. _textui.logging:

Logging
=======

PHPUnit can write test results to log files in various formats:

- ``--log-otr <file>`` writes test results in Open Test Reporting (OTR) XML format (recommended)
- ``--log-junit <file>`` writes test results in JUnit XML format (legacy)
- ``--log-teamcity <file>`` writes test results in TeamCity format (used by PhpStorm)
- ``--testdox-html <file>`` writes test results in TestDox format as an HTML file
- ``--testdox-text <file>`` writes test results in TestDox format as a plain text file
- ``--log-events-text <file>`` writes all test runner events as plain text
- ``--log-events-verbose-text <file>`` writes all test runner events with extended information

These logfiles are commonly used for CI tool integration and reporting.

The ``--testdox-html`` and ``--testdox-text`` options write a report to a file; they are not intended to replace or augment the console output. For TestDox-formatted console output use ``--testdox`` (see :ref:`textui.output.alternative-formats.testdox`).

Logging can also be configured in the XML configuration file (see :ref:`appendixes.xml-configuration-file.logging`).

The ``--no-logging`` option ignores all logging configured in the XML configuration file.


.. _textui.test-execution-order:

Test execution order
====================

The ``--order-by`` option controls the order in which tests are executed. Supported values include:

``default``

    Tests are executed in the order they are discovered

``defects``

    Tests that failed in a previous run are executed first. This requires the result
    cache (enabled by default, see ``--cache-result``)

``duration``

    Tests are ordered by duration, shortest first. This requires the result cache

``random``

    Tests are executed in random order. Use ``--random-order-seed`` to make the order
    reproducible

``reverse``

    Tests are executed in reverse discovery order

``size``

    Tests are ordered by size (small, medium, large, unknown)

``depends``

    Tests are reordered to satisfy ``#[Depends]`` declarations

``no-depends``

    Tests are not reordered to satisfy ``#[Depends]`` declarations

Multiple values can be combined: ``--order-by defects,random`` runs previously failing tests first, then executes the remaining tests in random order.

Convenience aliases are available: ``--resolve-dependencies`` (for ``--order-by depends``), ``--ignore-dependencies`` (for ``--order-by no-depends``), ``--random-order`` (for ``--order-by random``), and ``--reverse-order`` (for ``--order-by reverse``).

.. parsed-literal::

    $ ./tools/phpunit --order-by random --random-order-seed 42
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.3
    Configuration: /path/to/project/phpunit.xml
    Random seed:   42

    ..                                                                  2 / 2 (100%)

    Time: 00:00.077, Memory: 10.00 MB

    OK (2 tests, 2 assertions)

See :ref:`appendixes.cli-options.execution` for the complete reference.
