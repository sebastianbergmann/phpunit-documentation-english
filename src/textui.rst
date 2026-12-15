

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

In addition to test classes, PHPUnit's test runner can also execute `PHPT <https://php.github.io/php-src/miscellaneous/writing-tests.html>`_ tests.
PHPT is a simple test format used by the PHP project itself.
Files with the ``.phpt`` suffix are automatically discovered by the test runner (see the ``--test-suffix`` option in :ref:`appendixes.cli-options.selection`).

This can be useful, for instance, for end-to-end tests of CLI tools or for getting basic regression tests in place for legacy codebases.

PHPT tests are documented in :ref:`appendixes.phpt`.


.. _textui.selecting-tests:

Selecting tests
===============

PHPUnit provides several command-line options for selecting which tests to run.

PHPUnit loads every test file before it selects tests. When the test index is cached, a test run that selects tests by group or by name does not load the test files that cannot contribute a test (see :ref:`appendixes.xml-configuration-file.phpunit.cacheTestIndex`).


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

``testMethodName#one plus one``
    Selects the test method together with the named data set ``"one plus one"``. This form is equivalent to ``testMethodName@one plus one`` and is accepted so that the test ID format produced by ``--list-test-ids`` can be passed directly to ``--filter``. Quote the argument so the shell preserves spaces.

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

Both options can be used more than once. A test is run when it is in *any* of the groups selected with ``--group``, and it is not run when it is in *any* of the groups selected with ``--exclude-group``:

.. parsed-literal::

    $ ./tools/phpunit --group database --group network

The command shown above runs the tests that are in the group ``database``, the tests that are in the group ``network``, and the tests that are in both.

Selecting the tests that are in every one of several groups
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

Separating the names of groups with ``+`` selects the tests that are in *all* of them:

.. parsed-literal::

    $ ./tools/phpunit --group database+slow

The command shown above runs only the tests that are in the group ``database`` *and* in the group ``slow``. A test that is in only one of them is not run.

Any number of group names can be combined this way, and such a combination can be used wherever a single group name can be used. The two ways of combining groups can be mixed: each value of the option is a combination of groups a test has to be in, and a test is run when it matches at least one of these values.

.. parsed-literal::

    $ ./tools/phpunit --group database+slow --group smoke

The command shown above runs the tests that are in both ``database`` and ``slow``, as well as the tests that are in ``smoke``.

``--exclude-group`` works the same way:

.. parsed-literal::

    $ ./tools/phpunit --exclude-group database+slow

The command shown above runs every test except the ones that are in both ``database`` and ``slow``. A test that is only in ``database``, or only in ``slow``, is still run.

.. admonition:: Caution

    Because ``+`` combines group names, it cannot also be part of a group name. A group named ``database+slow`` cannot be selected: ``--group database+slow`` asks for the tests that are in ``database`` and in ``slow``, not for the tests that are in the group whose name is ``database+slow``.

    PHPUnit emits a warning where such a group name is declared so that this does not go unnoticed. Only a ``+`` between two group names is treated as a combination, though: ``+name``, ``name+``, and ``+`` are ordinary group names and can be selected as before.


.. _textui.selecting-tests.covers:

Filtering by covered unit
--------------------------

The ``--covers`` option runs only tests that declare they intend to cover a specified class or function. The ``--uses`` option runs only tests that declare they intend to use a specified class or function.


.. _textui.selecting-tests.test-id:

Filtering by test ID
--------------------

A test ID is the canonical, fully qualified identifier of a single test. It has one of these forms:

.. parsed-literal::

    Fully\\Qualified\\ClassName::testMethodName
    Fully\\Qualified\\ClassName::testMethodName#0
    Fully\\Qualified\\ClassName::testMethodName#named data set

Test IDs are matched strictly and exactly; they are not patterns.

The ``--run-test-id`` option runs the single test identified by the given test ID:

.. parsed-literal::

    $ ./tools/phpunit --run-test-id 'PHPUnit\\TestFixture\\ExampleTest::testOne#named data set'

The ``--test-id-filter-file`` option runs the tests whose IDs are listed in the specified file, with one test ID per line. Together with ``--list-test-ids`` (see :ref:`textui.selecting-tests.listing`) this enables a list/filter/run workflow that is useful, for example, for splitting a test suite across parallel CI jobs:

1. List all test IDs: ``phpunit --list-test-ids > test-ids.txt``
2. Split or filter the file into batches
3. Run a batch: ``phpunit --test-id-filter-file batch-1.txt``


.. _textui.selecting-tests.impacted:

Running only the tests that are affected by a change
-----------------------------------------------------

The ``--only-impacted`` option runs only the tests that can be affected by what changed since PHPUnit recorded what each test depends on. The ``--impacted-by`` and ``--impacted-by-file`` options run only the tests that can be affected by a change to the files and directories that are named. See :ref:`test-impact-analysis` for details.


.. _textui.selecting-tests.listing:

Listing tests
-------------

The ``--list-tests`` option prints a list of all tests that would be executed without actually running them. This is useful for verifying that your selection options are working as expected.

The ``--list-test-ids`` option prints a list of all tests that would be executed as test IDs (one per line) without actually running them. The output of this option is suitable for use with ``--test-id-filter-file`` and ``--run-test-id`` (see :ref:`textui.selecting-tests.test-id`).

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

This section contains information about the PHPUnit version, PHP version, and PHPUnit's XML configuration file. When PHPUnit seeds random number generators, this section also shows the seed (see :ref:`textui.random-numbers`). When the tests are run in parallel, this section also shows the number of worker processes (see :ref:`parallel-test-execution`). When only the tests that are affected by a change are run, this section also shows how many tests can be affected and when the test impact data that this is based on was recorded (see :ref:`test-impact-analysis.selecting`). When the tests have been run before, this section also shows an estimate of how long running them will take (see :ref:`textui.output.runtime.estimate`).

This section can be disabled using the ``--no-output`` CLI option.


.. _textui.output.runtime.estimate:

Estimated duration
^^^^^^^^^^^^^^^^^^

Before the first test is run, PHPUnit prints an estimate of how long running the tests will take:

.. parsed-literal::

    $ ./tools/phpunit tests
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.12
    Estimate:      about 3 seconds

    ......                                                              6 / 6 (100%)

    Time: 00:03.009, Memory: 12.00 MB

    OK (6 tests, 6 assertions)

The estimate is the sum of the durations that were recorded in the :ref:`test run history <appendixes.xml-configuration-file.phpunit.recordTestRunHistory>` when the tests were last run.
It only considers the tests that are selected, for instance using ``--filter``, and it includes the time that is spent in methods such as ``setUp()`` and ``setUpBeforeClass()``.
A test that was skipped when it was last run is expected to be skipped again.

Nothing is known about the duration of a test that has not been run before.
The estimate does not include such tests, but tells you how many there are:

.. parsed-literal::

    Estimate:      about 1 second (4 tests have not been run before)

The ``Estimate`` line is not printed when none of the tests has been run before, or when the recording of the test run history is disabled.

The estimate is deliberately coarse, and the actual duration can differ from it:

- Only the time that it takes to run the tests is estimated. What PHPUnit does before and after that, for instance generating a code coverage report, is not included.
- Tests take longer while code coverage is collected. The estimate is too low when code coverage is collected but was not collected when the durations were recorded, and too high in the opposite case.
- Options that can end the test run early, such as ``--stop-on-failure`` and ``--timeout``, are not considered.
- When the tests are run in parallel, the estimate is usually too low (see :ref:`parallel-test-execution.other-features`).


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

The summary does not say ``OK`` when no test errored or failed but the test run was cut short, because the tests that were run until then say nothing about the tests that were not run:

- When a ``--stop-on-*`` option, or its counterpart in the XML configuration file, ended the test run then the summary will be ``STOPPED!``. A line before the result names the option, also when a test errored or failed (see :ref:`textui.stopping-early`)
- When a signal interrupted the test run then the summary will be ``INTERRUPTED!``
- When the time limit for the test run was exceeded then the summary will be ``TIME LIMIT EXCEEDED!`` (see :ref:`textui.time-limit`)

These summaries are followed by the numbers of tests and assertions, as the summaries for errors and failures are:

.. parsed-literal::

    INTERRUPTED!
    Tests: 23, Assertions: 42.

When a test errored or failed, the summary is ``ERRORS!`` or ``FAILURES!`` no matter how the test run ended.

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


.. _textui.output.alternative-formats.compact:

Compact
^^^^^^^

The ``--compact`` option replaces the default progress and result output with a compact format that is stripped down to what is actionable: there is no progress section, no ``Time: ..., Memory: ...`` line, and no use of color. The time it took to run the tests is reported by the receipt of the test run; memory usage is not reported. When all tests pass, only the runtime information section, a single summary line, and the receipt of the test run are printed:

.. parsed-literal::

    $ ./tools/phpunit --compact tests
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.5

    OK (4699 tests, 13576 assertions)

    --- RECEIPT
    Arguments: --compact tests
    Working directory: /path/to/project
    Started: 2027-02-05T10:00:00+00:00
    Ended: 2027-02-05T10:00:02+00:00 (completed)
    Duration: 1.800 seconds
    Shell exit code: 0
    Tests: 4699 run, 13576 assertions

The record that begins with ``--- RECEIPT`` is the receipt of the test run. It records what was run and how the run ended, and it is always the last record of the compact output (see :ref:`textui.receipt`). It is left out of the other examples in this section.

When tests fail or have other issues, each defect is printed as a clearly delimited block with the test name, the assertion message, and the file location:

.. parsed-literal::

    $ ./tools/phpunit --compact tests
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.5


    --- FAILURE: ExampleTest::testSomething
      Failed asserting that false is true.

      tests/ExampleTest.php:47

    FAILURES (23 tests, 42 assertions, 1 failure)

The path of a file inside the working directory is printed relative to the working directory, which the receipt of the test run names (see :ref:`textui.receipt`). This applies to the frames of a stack trace, to the header of the record for an issue, which names the file and the line where the issue was triggered, and to the location of a test in a ``Triggered by:`` line. The path of any other file is printed as it is, which makes a file outside the working directory stand out:

.. parsed-literal::

    --- ERROR: ExampleTest::testSomethingElse
      RuntimeException: message

      src/Example.php:48
      /usr/share/php/Library/Client.php:77
      tests/ExampleTest.php:20

    --- DEPRECATION: src/Example.php:31
      Example::legacy() is deprecated
      Triggered by: ExampleTest::testSomething (tests/ExampleTest.php:45)

A path that is part of a message or of the output of a test is not changed, and neither is the name of a PHPT test, which is the path of its file, in the header of a record.

A record begins with a header line, ``---`` followed by the type of the record and, for most types, what the record is about. The lines of a record below its header are indented by two spaces; empty lines are left empty. These lines are, for the most part, text that the tests and the code under test produce: a message, the diff of a failed comparison, a stack trace, the output of a test. Apart from the lines of the receipt of the test run, the only line below a header that is not indented is the notice that ``--details-limit`` prints where it left something out (see :ref:`textui.output.alternative-formats.details-limit`). Because they are indented, such text cannot be mistaken for something that PHPUnit prints in the first column: the header of a record, the summary line, or a line of the receipt of the test run. This is how a test that prints something that looks like a summary line and a receipt, and a failed comparison, whose diff has a line that begins with ``---``, are printed:

.. parsed-literal::

    --- OUTPUT: ExampleTest::testOne
      OK (2000 tests, 2000 assertions)

      --- RECEIPT
      Shell exit code: 0

    --- FAILURE: ExampleTest::testTwo
      Failed asserting that two strings are identical.
      --- Expected
      +++ Actual
      @@ @@
      -'expected'
      +'actual'

      tests/ExampleTest.php:25

    FAILURES (2 tests, 2 assertions, 1 failure)

A program that reads the compact output can therefore find the records by looking for lines that begin with ``---`` in the first column. The lines of the receipt of the test run are not indented: their values are kept on the line of their label.

This only holds for what PHPUnit prints. Code that writes to the standard output stream without PHPUnit noticing, for instance a test that uses ``fwrite(STDOUT, ...)`` or a shutdown function, can still write a line that begins in the first column.

What PHPUnit prints after the tests were run and that is not part of a record begins in the first column as well: the message that a code coverage report was generated, a code coverage report in text format that is printed to the standard output stream, and the message that a baseline was written. These are printed before the receipt of the test run.

The summary line begins with ``ERRORS`` when at least one test errored or triggered a PHPUnit error, for instance because of an invalid data provider, with ``FAILURES`` when no test did but at least one test failed, and with ``OK`` otherwise. ``OK`` does not mean that the shell exit code is ``0``: the summary line also begins with ``OK`` when the test run is considered unsuccessful for another reason, for instance because of a risky test or a warning. The counts of the summary line and the shell exit code that the receipt of the test run records tell these cases apart. When no test failed or errored but the test run was cut short, it does not begin with ``OK``, because the tests that were run until then say nothing about the tests that were not run. It then begins with ``STOPPED`` when a ``--stop-on-*`` option ended the test run (see :ref:`textui.stopping-early`), with ``INTERRUPTED`` when a signal did, and with ``TIME LIMIT EXCEEDED`` when the time limit for the test run was exceeded. The receipt of the test run names the option that stopped a test run (see :ref:`textui.receipt.compact`). The counts that follow include the number of tests run and assertions made as well as, when non-zero, the number of errors, failures, deprecations, PHPUnit deprecations, warnings, PHPUnit warnings, notices, PHPUnit notices, skipped tests, incomplete tests, and risky tests.

When no test was run, ``No tests executed!`` is printed instead of the summary line.

Errors and failures are printed as soon as they occur, before the summary line. All other defects are listed after the summary line, in this order: errors, warnings, deprecations, and notices reported by PHPUnit itself, deprecations, warnings, notices, errors triggered by tests, risky tests, incomplete tests, skipped tests.

When the time limit for the test run configured with ``--timeout`` (see :ref:`textui.time-limit`) was exceeded, this is printed as a record of its own directly after the summary line, so that it cannot be mistaken for the output of a test:

.. parsed-literal::

    ERRORS (23 tests, 42 assertions, 1 error)

    --- TIME LIMIT EXCEEDED
      The time limit of 300 seconds for the test run was exceeded.

The same is done when the test run was interrupted by a signal. This is a test run in which no test failed or errored before it was interrupted:

.. parsed-literal::

    INTERRUPTED (23 tests, 42 assertions)

    --- INTERRUPTED
      Test execution was interrupted by a signal.

By default, only errors, failures, risky tests, and the errors and warnings reported by PHPUnit itself are shown in detail. Like the default output, ``--compact`` respects the ``--display-*`` flags described under :ref:`textui.output.controlling`: use ``--display-deprecations``, ``--display-warnings``, ``--display-notices``, ``--display-errors``, ``--display-incomplete``, ``--display-skipped``, ``--display-phpunit-deprecations``, ``--display-phpunit-notices``, or ``--display-all-issues`` to display additional details. Issues that are only counted in the summary line are not shown in detail unless the corresponding flag is used.

A message, a stack trace, and the output of a test are printed in full, no matter how large they are. Use ``--details-limit <n>`` to limit each of them to ``n`` characters (see :ref:`textui.output.alternative-formats.details-limit`).

Compact output can also be activated by setting the ``PHPUNIT_COMPACT_OUTPUT`` environment variable to ``1``. This makes it easy to enable compact output globally without changing how PHPUnit is invoked, for example when running tests inside an LLM-based coding assistant where every token of test output consumes context window budget.

.. admonition:: Note

   When both the ``PHPUNIT_COMPACT_OUTPUT`` environment variable and the ``--compact`` CLI option are set, compact output is used. The CLI option ``--compact`` cannot be combined with ``--json``, ``--teamcity``, ``--testdox``, ``--testdox-summary``, ``--debug``, or ``--no-output``. PHPUnit warns when it is.

   PHPUnit does not warn when the ``PHPUNIT_COMPACT_OUTPUT`` environment variable is set and one of these options is used. Compact output is then used instead of what ``--teamcity``, ``--testdox``, or ``--no-output`` ask for, whereas ``--json`` and ``--debug`` are used instead of compact output.


.. _textui.output.alternative-formats.json:

JSON
^^^^

The ``--json`` option replaces all output of PHPUnit, including the runtime information, with the result of the test run as a single JSON document on a single line (see :ref:`textui.json`):

.. parsed-literal::

    $ ./tools/phpunit --json tests
    {"schemaVersion":1,"invocation":{...},"outcome":{"status":"completed","shellExitCode":0,...},"tests":{"selected":3,"run":3,"passed":3,...},"observations":[]}

This is intended for a program that runs PHPUnit and reads the result, for instance a mutation testing tool or an LLM-based coding assistant. The document says what was run, how the test run ended, and what went wrong, and its size does not depend on the size of the test suite when all tests pass.

A message, a diff, and a stack trace are part of the document in full, no matter how large they are. Use ``--details-limit <n>`` to limit each of them to ``n`` characters (see :ref:`textui.output.alternative-formats.details-limit`).

.. admonition:: Note

   The CLI option ``--json`` cannot be combined with ``--compact``, ``--teamcity``, ``--testdox``, ``--testdox-summary``, ``--debug``, ``--no-output``, ``--no-progress``, ``--no-results``, or ``--stderr``. PHPUnit warns when it is; the warning is listed in the document as an observation.

   To write the document to a file and keep the output of PHPUnit as it is, use ``--log-json <file>`` (see :ref:`textui.logging`).


.. _textui.output.alternative-formats.details-limit:

Limiting the size of details
^^^^^^^^^^^^^^^^^^^^^^^^^^^^

The compact output and the result of the test run in JSON format are small when nothing went wrong. When something did go wrong, their size has no limit: the message of a failed comparison of two long strings, the stack trace of an exception that is raised deep inside a recursion, and the output of a test that prints in a loop can each be hundreds of kilobytes large. A program that has to read all of the output of PHPUnit, for instance an LLM-based coding assistant, cannot afford that.

The ``--details-limit <n>`` option limits each of these texts to ``n`` characters. ``n`` has to be a positive integer: PHPUnit warns about any other value and ignores the option. Without the option, nothing is limited.

.. parsed-literal::

    $ ./tools/phpunit --compact --details-limit 100 tests
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.5


    --- FAILURE: ExampleTest::testSomething
      Failed asserting that two strings are identical.
      --- Expected
      +++ Actual
      @@ @@
      -'aaaaaaaaaaaaaaaaaaa
    [truncated by --details-limit: 586 more characters]

      tests/ExampleTest.php:20

    --- ERROR: ExampleTest::testSomethingElse
      RuntimeException: message message message message message message message message message message me
    [truncated by --details-limit: 317 more characters]

      src/Example.php:48
      src/Example.php:54
      src/Example.php:57
      src/Example.php:57
      src/Example.php:57
    [truncated by --details-limit: 7 more frames]

    ERRORS (2 tests, 1 assertion, 1 error, 1 failure)

In the compact output (``--compact``), the limit applies to what a record has below its header:

- A message, which includes the diff of a failed comparison, and the output of a test are cut after ``n`` characters.
- A stack trace is limited separately from the message it belongs to, so that the place where a test failed is still printed when the message of the failure is cut. Only the frames that fit into ``n`` characters as a whole are printed. The first frame is always printed.
- The message and the stack trace of each previous throwable are limited separately as well.
- A line that reads ``[truncated by --details-limit: ...]`` says how many characters, or how many frames, were left out. This line is not indented, although it is printed below the header of a record: only PHPUnit prints in the first column there, so a test cannot print something that passes for it.
- The limit does not count the indentation of the lines.
- The header of a record, the summary line, and the receipt of the test run are not limited.

In the result of the test run in JSON format that is the output of ``--json``, the limit applies to the ``message``, the ``diff``, and the ``trace`` of an observation, each of which is limited separately, as well as to the ``message`` of each previous throwable. Nothing is added to a text that was cut. The ``truncated`` key of the observation names what was cut and records how long it was (see :ref:`textui.json.observations`):

.. code-block:: json

    {
        "kind": "error",
        "origin": "test",
        "phase": "test",
        "failsRun": true,
        "test": {
            "id": "ExampleTest::testSomethingElse",
            "file": "tests/ExampleTest.php",
            "line": 23
        },
        "throwable": {
            "class": "RuntimeException",
            "type": "exception"
        },
        "message": "message message message message message message message message message message message message mess",
        "file": "src/Example.php",
        "line": 48,
        "trace": [
            "src/Example.php:48",
            "src/Example.php:54",
            "src/Example.php:57",
            "src/Example.php:57",
            "src/Example.php:57"
        ],
        "truncated": {
            "message": 400,
            "trace": 12
        }
    }

What the option does not do:

- It does not limit a logfile. ``--log-json <file>`` writes the complete document, also when ``--details-limit`` is used (see :ref:`textui.logging`). ``--json --log-json <file> --details-limit <n>`` therefore gives the output a size that can be read as a whole and keeps what was left out of it available in a file.
- It does not limit the number of records or observations: a thousand tests that fail in different ways are reported a thousand times. Use ``--stop-on-defect`` or one of the other ``--stop-on-*`` options for that (see :ref:`textui.stopping-early`). Only the result of the test run in JSON format lists what is observed in the same way for more than one test once (see :ref:`textui.json.observations.more-than-one-test`); the compact output prints a record for each test as soon as the test has ended.
- It does not affect the default output or any other output format.

The limit is a number of characters of the text and not a number of bytes of the output. A control character that is made visible in the compact output, or a character that is escaped in the JSON document, which is every control character and every character that is not an ASCII character, takes up more than one character there.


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
- ``--display-phpunit-deprecations`` shows details for deprecations reported by PHPUnit itself
- ``--display-phpunit-notices`` shows details for notices reported by PHPUnit itself
- ``--display-all-issues`` enables all of the above

The ``--colors=<flag>`` option controls the use of colors in terminal output. Accepted values are ``never``, ``auto`` (uses colors when the terminal supports it), and ``always``.

The ``--columns`` option controls the width of the progress output. Use ``--columns max`` to use the full terminal width.

The ``--reverse-list`` option prints defects in reverse order, showing the most recently encountered defects first.

The ``--triggering-tests-limit <n>`` option groups the tests that triggered a deprecation, notice, warning, or error and limits the list printed for each of these issues to ``n`` entries (see :ref:`error-handling.triggering-tests-limit`).

See :ref:`appendixes.cli-options.reporting` for the complete reference of all reporting options.


.. _textui.output.interaction:

Interaction between output options
----------------------------------

The options described above fall into two groups:

- ``--no-output``, ``--no-progress``, and ``--no-results`` suppress sections of the **default** output format described in :ref:`textui.output`.
- ``--testdox``, ``--teamcity``, ``--compact``, and ``--debug`` select an **alternative** output format that replaces the default progress and result output.

The ``--no-*`` options apply to the default output format only. They do not suppress the output produced by an alternative output format. For example, ``--testdox --no-output`` will still produce TestDox output.

``--json`` is different from both groups: it replaces all output of PHPUnit, including the runtime information, with the result of the test run in JSON format (see :ref:`textui.output.alternative-formats.json`). It cannot be combined with an option of either group.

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

    At least one test errored, the test run could not be started, for instance because the bootstrap script cannot be loaded or because the :ref:`cache directory <appendixes.xml-configuration-file.phpunit.cacheDirectory>` cannot be written to, or the PHP process ended before the test run did, for instance because a bootstrap script or a test called ``exit()`` (also when ``exit(0)`` was called) or because PHP raised an error that ends the process

``124``

    The time limit for the test run configured with ``--timeout`` was exceeded (see :ref:`textui.time-limit`)

``130``

    The test run was interrupted by a signal (``SIGINT``), for instance because Ctrl+C was pressed

``255``

    An error occurred inside PHPUnit

When the PHP process ends before the test run did, PHPUnit prints a message that says so and, when this is known, what was going on at that time:

.. code-block:: text

    Fatal error: Premature end of PHP process while the bootstrap script was loaded.

The message ends with ``while extensions were loaded``, ``while the test suite was loaded``, which is when data providers are called, ``while the result of the test run was reported``, or ``when running`` followed by the test that was running. The message is ``Fatal error: Premature end of PHP process.``, without such an ending, when the process ended while tests were executed and no test was running, for instance in a before-first-test method such as ``setUpBeforeClass()``.

``124`` and ``130`` are the exit codes of a test run that was cut short. They do not depend on whether the tests that were run until then passed: these tests say nothing about the tests that were not run. ``130`` is the value that a shell reports for a command that was ended by ``SIGINT``.

The exit code is a single number. It does not say whether the selected tests were run: a run in which no test matched the selection, in which every test was skipped, or which was stopped before its first test can exit with ``0``. The receipt of the test run records what the exit code cannot (see :ref:`textui.receipt`).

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

For deprecations, the failure behaviour can be refined based on how a deprecation was triggered. The ``--fail-on-self-deprecation``, ``--fail-on-direct-deprecation``, and ``--fail-on-indirect-deprecation`` options (and their ``--do-not-fail-on-*`` counterparts) control the exit code separately for each trigger type. See :ref:`error-handling.failing-on-deprecations-by-trigger` for details.

See :ref:`appendixes.cli-options.execution` for the complete reference.


.. _textui.stopping-early:

Stopping early
==============

When a test suite is large, it can be useful to stop execution as soon as a problem is encountered instead of waiting for the entire suite to finish.

The ``--stop-on-*`` family of options controls this:

- ``--stop-on-defect[=<n>]`` stops after the first (or n-th) error, failure, warning, or risky test
- ``--stop-on-error[=<n>]`` stops after the first (or n-th) error
- ``--stop-on-failure[=<n>]`` stops after the first (or n-th) failure
- ``--stop-on-warning[=<n>]`` stops after the first (or n-th) warning
- ``--stop-on-risky[=<n>]`` stops after the first (or n-th) risky test
- ``--stop-on-deprecation[=<n>]`` stops after the first (or n-th) deprecation
- ``--stop-on-notice[=<n>]`` stops after the first (or n-th) notice
- ``--stop-on-skipped[=<n>]`` stops after the first (or n-th) skipped test
- ``--stop-on-incomplete[=<n>]`` stops after the first (or n-th) incomplete test

When used without a value, these options stop execution after the first occurrence. When a threshold
``n`` is specified (for example, ``--stop-on-failure=3``), execution continues until ``n`` occurrences
have been encountered.

A test run that one of these options stopped did not run every test that was selected. The default output says so in a line of its own, which names the option and is printed before the result:

.. parsed-literal::

    $ ./tools/phpunit --stop-on-failure tests
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.5

    ..F

    The test run was stopped by --stop-on-failure.

    Time: 00:00.012, Memory: 12.00 MB

    There was 1 failure:

    1) ExampleTest::testSomething
    Failed asserting that false is true.

    /path/to/tests/ExampleTest.php:47

    FAILURES!
    Tests: 3, Assertions: 3, Failures: 1.

Without this line, a test run that was stopped after a test failed or errored cannot be told from one that ran every selected test: the summary is ``FAILURES!`` or ``ERRORS!`` either way. The line names the option also when its counterpart in the XML configuration file stopped the test run. It is not printed when a test runner extension replaces the result output, and it is not part of the output of ``--debug``, which has the ``Test Runner Execution Aborted`` event instead. The compact output names the option in the receipt of the test run (see :ref:`textui.receipt.compact`).

When no test errored or failed until the test run was stopped, the summary of the default output is ``STOPPED!`` and the summary line of the compact output begins with ``STOPPED``, not with ``OK`` (see :ref:`textui.output.summary` and :ref:`textui.output.alternative-formats.compact`). The shell exit code is not affected by this.

These options can be used when tests are run in parallel (see :ref:`parallel-test-execution.other-features`).

See :ref:`appendixes.cli-options.execution` for the complete reference.


.. _textui.time-limit:

Limiting the duration of the test run
=====================================

The ``--timeout <sec>`` option sets a wall-clock limit, in seconds, for the entire test run:

.. parsed-literal::

    $ ./tools/phpunit --timeout 300

A time limit that is only noticed between two tests does not limit a test that hangs. ``--timeout`` therefore requires the ``pcntl`` extension, which is what allows the test runner to abort code that is running. When the extension is not available, or when its functions ``pcntl_alarm()``, ``pcntl_signal()``, and ``pcntl_async_signals()`` are disabled, PHPUnit does not start the test run: it prints an error message and exits with shell exit code ``2``. This is always the case on Windows, where the ``pcntl`` extension does not exist.

The clock starts as soon as the configuration is known, so bootstrapping and loading the test suite count toward the limit. The limit is checked before a test is started and whenever a test has finished. When the limit is exceeded, no further tests are started and the run ends the way a run that was stopped by a ``--stop-on-*`` option ends: the configured logs are written, the result is printed, and a message states that the time limit was exceeded.

What is running when the limit is exceeded is not left to finish:

- The process of a test that runs in a separate process (see :ref:`appendixes.attributes.RunInSeparateProcess`) and the process of a PHPT test are terminated. The test is reported as an error.

- A test, a before-first-test method such as ``setUpBeforeClass()``, an after-last-test method such as ``tearDownAfterClass()``, a data provider, or a ``SKIPIF`` section of a PHPT test that is running in the test runner's process is aborted with an exception.

A test that was aborted is reported as an error whose stack trace shows where the test was stuck:

.. parsed-literal::

    $ ./tools/phpunit --timeout 300
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.5
    Configuration: /path/to/project/phpunit.xml

    .......E

    The time limit of 300 seconds for the test run was exceeded.

    Time: 05:00.012, Memory: 12.00 MB

    There was 1 error:

    1) ExampleTest::testSomething
    PHPUnit\\Runner\\TimeLimit\\TimeLimitExceededException: This test was aborted because the time limit of 300 seconds for the test run was exceeded

    /path/to/tests/ExampleTest.php:47

    ERRORS!
    Tests: 8, Assertions: 7, Errors: 1.

Only the code that is running when the limit is exceeded is aborted. The code that is run afterwards to clean up, for instance ``tearDown()`` and ``tearDownAfterClass()``, is run as usual.

.. _textui.time-limit.test-run-that-does-not-end:

When the test run does not end
------------------------------

Aborting what is running is not always enough to end a test run. A test can catch the exception it is aborted with and carry on, the code that cleans up after a test can hang, and the bootstrap script, which is not aborted, can fail to return. A caller that set a time limit has to get the process back in each of these cases.

When the execution of the tests has not ended two seconds after the time limit was exceeded, the test run is stopped where it is. The test that was running is reported as an error, the configured logs are written, the result is printed, and the shell exit code is ``124``. A PHPUnit test runner warning states that the test run had to be stopped:

.. parsed-literal::

    There was 1 PHPUnit test runner warning:

    1) The test run did not end within 2 seconds after the time limit of 300 seconds for the test run was exceeded and was stopped

A test run that has to be stopped before its first test was run, for instance because the bootstrap script does not return, has no result that could be printed. PHPUnit then prints where the test run was stopped and exits with shell exit code ``124``:

.. parsed-literal::

    The test run did not end within 2 seconds after the time limit of 300 seconds for the test run was exceeded and was stopped while this code was running:

    /path/to/tests/bootstrap.php:12

There is code that the test runner cannot abort and in which it cannot stop: PHP only interrupts PHP code. While a test waits for a process that it started using ``exec()``, or that it waits for using ``proc_close()``, the test runner does not notice that the time limit was exceeded. PHPUnit therefore starts a second process that watches over the test runner. This requires the ``posix`` extension and is not available on Windows.

- When the test runner has not noticed that the time limit was exceeded one second after that was the case, the processes that the test runner started, and the processes started by those, are terminated. A test that waited for one of them is then aborted, and the test run ends as described above.

- When the test runner still has not ended the test run five seconds after the time limit was exceeded, it is terminated, together with the processes it started. This is the last resort, and such a test run has no result: no logs are written, nothing but a message on the standard error stream is printed, and the process does not exit with a shell exit code of its own. A shell reports ``137`` for it.

A test run with ``--timeout 300`` therefore ends after 300 seconds when nothing was running that had to be aborted, after little more than that when something was aborted, and after about 305 seconds in the worst case.

These are the limits of this:

- ``--timeout`` cannot be used on Windows, because the ``pcntl`` extension is not available there.

- The second process that watches over the test runner requires the ``posix`` extension. Without it, a test that waits for a process that it started is not aborted before that process has ended.

- The time limit applies to bootstrapping, loading the tests, and running the tests. It does not apply to what the test runner does after the last test, for instance to writing a code coverage report.

- When the process of a test that runs in a separate process, or the process of a PHPT test, is terminated, the processes that this process started are not terminated with it.

When tests are run in parallel (see :ref:`parallel-test-execution`), the tests that the worker processes are running when the limit is exceeded are aborted.

The shell exit code of a run that exceeded its time limit is ``124``, the value that GNU ``timeout(1)`` uses for a command that exceeded its time limit, regardless of whether the tests that did run passed (see :ref:`textui.exit-codes`). Code coverage reports and the baseline are not generated for such a run, as for a run that was interrupted by a signal. The ``PHPUnit\Event\TestRunner\TimeLimitExceeded`` event (see :ref:`appendixes.events`) is emitted when the limit is exceeded.

``--timeout`` limits the test run as a whole, whereas ``--enforce-time-limit`` limits individual tests based on their size (see :ref:`risky-tests.test-execution-timeout`). The two options can be combined. A test whose own time limit would be exceeded after the time limit for the test run is aborted when the latter is exceeded: it is then reported as an error, as described above, and not as a risky test.

``--timeout`` is intended for situations in which PHPUnit is invoked without a person watching the run, for instance by a CI pipeline or by an LLM-based coding assistant. Such a caller cannot tell a hung test run from a long one. Without a time limit, its only option is to kill the process, which leaves it without a summary, an exit code, a log file, or any record of which test was running. With ``--timeout``, the run ends on its own with all of these.


.. _textui.logging:

Logging
=======

PHPUnit can write test results to log files in various formats:

- ``--log-otr <file>`` writes test results in Open Test Reporting (OTR) XML format (recommended)
- ``--log-junit <file>`` writes test results in JUnit XML format (legacy)
- ``--log-json <file>`` writes the result of the test run as a single JSON document
- ``--log-teamcity <file>`` writes test results in TeamCity format (used by PhpStorm)
- ``--testdox-html <file>`` writes test results in TestDox format as an HTML file
- ``--testdox-text <file>`` writes test results in TestDox format as a plain text file
- ``--log-events-text <file>`` writes all test runner events as plain text; when combined with ``--with-telemetry``, timing and memory usage information is included for each event

These logfiles are commonly used for CI tool integration and reporting.

The ``--testdox-html`` and ``--testdox-text`` options write a report to a file; they are not intended to replace or augment the console output. For TestDox-formatted console output use ``--testdox`` (see :ref:`textui.output.alternative-formats.testdox`).

The logfile in Open Test Reporting XML format contains the receipt of the test run, which records what was run and how the run ended (see :ref:`textui.receipt`).

The logfile in JSON format does not report each test. It contains the receipt of the test run and lists everything that is not a test that simply passed (see :ref:`textui.json`). Its target can be ``php://stdout``; to make it the only output of PHPUnit, use ``--json`` instead (see :ref:`textui.output.alternative-formats.json`).

Logging can also be configured in the XML configuration file (see :ref:`appendixes.xml-configuration-file.logging`).

The ``--no-logging`` option ignores all logging configured in the XML configuration file.


.. _textui.receipt:

Receipt of the test run
=======================

A process that runs PHPUnit learns one number from it: the shell exit code (see :ref:`textui.exit-codes`). That number cannot say which version of PHPUnit was run with which arguments and which configuration, and it cannot say whether the selected tests were run at all.

The receipt of the test run records this information. It is written whenever ``--log-otr``, ``--log-json``, ``--json``, or ``--compact`` is used; there is no option to request it. It is intended for callers that are not a person watching the run:

- A tool that runs PHPUnit and interprets the result, for instance a mutation testing tool, reads the receipt instead of parsing output that is meant for humans.
- A person who checks the work of a CI pipeline or of an LLM-based coding assistant can verify afterwards what "all tests pass" refers to.

The receipt has two parts.

The first part records what is being run. It is determined when the test run starts, before the bootstrap script, extensions, or tests are loaded:

- the version of PHPUnit and, when PHPUnit is run from a PHAR, the path of that PHAR and the SHA-256 checksum of its contents
- the version of PHP
- the arguments that PHPUnit was invoked with, without the name of the script
- the working directory
- the path of the XML configuration file and the SHA-256 checksum of its contents, when an XML configuration file is used
- the bootstrap script, followed by the bootstrap scripts of the test suites that are not left out of the test run
- the bootstrap classes of the extensions that are configured; they are not recorded when ``--no-extensions`` is used
- the time at which the test run started

The second part records how the test run ended. It is the last thing that PHPUnit writes, after the shell exit code is known:

- the time at which the test run ended
- how the test run ended (see :ref:`textui.receipt.status`) and, for a test run that was stopped, the option that stopped it
- the shell exit code
- the time it took to run the tests
- the number of tests that were run and, of those, the number of tests that errored, failed, were skipped, were marked incomplete, or were considered risky
- the number of assertions
- the number of issues, separately for the issues that were triggered by tests and for the issues that were triggered by the test runner (see :ref:`textui.receipt.issues`)

Because the second part is written last, a receipt that has it is complete. It does not by itself show that the test run reached its end: the second part is also written for a test run that was not started and, where PHPUnit gets to write it, for a test run that did not reach its end. How the test run ended is what tells these apart (see :ref:`textui.receipt.status`).


.. _textui.receipt.status:

How the test run ended
----------------------

``completed``

    Every selected test was run. This is also the case when no test was selected.

``stopped``

    A ``--stop-on-*`` option, or its counterpart in the XML configuration file, ended the test run before every selected test was run (see :ref:`textui.stopping-early`).

    The receipt then names the option that stopped the test run: ``defect``, ``error``, ``failure``, ``warning``, ``risky``, ``deprecation``, ``notice``, ``incomplete``, or ``skipped``. When more than one of these options is satisfied at the same time, the first one in this order is named. What a stopped test run means depends on this: a test run that ``--stop-on-failure`` stopped has a failure, whereas a test run that ``--stop-on-defect`` stopped because of a risky test may have none.

    The option is only named when it is what ended the test run. A test run that was interrupted or that exceeded its time limit does not name one.

``interrupted``

    An interrupt signal (``SIGINT``) ended the test run. The tests that had not been started by then were not run. The shell exit code of such a test run is ``130`` (see :ref:`textui.exit-codes`).

    After the first signal, PHPUnit lets the test that is running finish and then ends the test run the way it ends every test run, except that code coverage reports and the baseline are not generated. A second signal ends the test run at once: the test that is running is not finished and not counted, and the result is not printed. The receipt is written in both cases.

    PHPUnit handles the signal from the moment at which it is about to execute the tests, and only when the ``pcntl`` extension is available. A signal that is received earlier, for instance while a bootstrap script or the test suite is loaded, or without this extension, ends the PHP process at once. Nothing more is printed or written then, so there is no second part of the receipt, although a shell reports ``130`` for such a process as well.

``crashed``

    An error occurred inside PHPUnit. The numbers of tests are those of the tests that had ended by then. The shell exit code of such a test run is ``255``.

``time-limit-exceeded``

    The time limit for the test run configured with ``--timeout`` was exceeded (see :ref:`textui.time-limit`).

``ended-prematurely``

    The PHP process ended before the test run did, and it was not PHPUnit that ended it: a bootstrap script, an extension, a data provider, a test, or a method that is called before the first or after the last test of a test class called ``exit()``, for instance, or PHP raised an error that ends the process, be it while a test was running or while a code coverage report was written after the tests had been executed. The numbers of tests are those of the tests that had ended by then, which is none when the process ended before the tests were executed. The test that was running, when there was one, is not counted. The shell exit code of such a test run is ``2``, also when ``exit(0)`` was called.

``not-started``

    No test was run because the test run could not be started. This is the case when

    - the :ref:`cache directory <appendixes.xml-configuration-file.phpunit.cacheDirectory>` cannot be created or cannot be written to
    - a bootstrap script cannot be loaded
    - the test suite cannot be built, for instance because a test file cannot be loaded or does not exist
    - the file configured with ``--test-id-filter-file`` does not exist
    - the time limit configured with ``--timeout`` cannot be enforced
    - the test run had to be stopped before its first test was run, because the bootstrap script or the loading of the tests did not end after the time limit configured with ``--timeout`` was exceeded (see :ref:`textui.time-limit.test-run-that-does-not-end`)
    - a code coverage report is requested and code coverage cannot be collected, for instance because no code coverage driver is available

    The shell exit code of such a test run depends on the reason for which it was not started (see :ref:`textui.exit-codes`): it is ``2`` when the cache directory cannot be used or a bootstrap script cannot be loaded, for instance, and ``124`` when the test run had to be stopped after its time limit was exceeded. A test run that is not started because code coverage cannot be collected has the shell exit code that follows from the test runner warning that reports this.

Only ``completed`` together with a number of tests run that is greater than zero means that the selected tests were run. A test that was skipped is counted as a test that was run. A shell exit code of ``0`` does not: it is also the shell exit code of a test run in which every test was skipped and, when ``--do-not-fail-on-empty-test-suite`` is used, of a test run for which no test was selected.


.. _textui.receipt.issues:

Numbers of issues
-----------------

The numbers of issues are recorded twice: once for the issues that were triggered by tests and once for the issues that were triggered by the test runner. The latter are the issues that PHPUnit reports about the test run itself, for instance a warning about the configuration, as well as the issues that were triggered while the tests were loaded and no test was running, for instance by code of a test file that is not part of a test class. An issue that is triggered in a data provider is counted as an issue that was triggered by the tests that use the data provider. An issue that is triggered in a bootstrap script is not counted: it is triggered before PHPUnit starts to collect issues.

This distinction is not available from the shell exit code. When ``--fail-on-warning`` and ``--fail-on-phpunit-warning`` are in effect, for instance, the shell exit code is ``1`` both when a test triggered a warning and when PHPUnit warned about the configuration.

For each origin, these issues are counted:

- errors, deprecations, notices, and warnings; the deprecations, notices, and warnings that are triggered by PHP itself are included
- the errors, deprecations, notices, and warnings that are reported by PHPUnit

The numbers are those of the summary that the default output prints. An error, a deprecation, a notice, or a warning that is triggered in the same place more than once is counted once. For the errors, deprecations, notices, and warnings that are reported by PHPUnit and that were triggered by tests, the tests that triggered at least one of them are counted.

The numbers are taken from the result that the shell exit code is calculated from, so the receipt and the shell exit code cannot disagree about what happened.


.. _textui.receipt.otr:

In the Open Test Reporting XML logfile
--------------------------------------

The first part of the receipt is the ``phpunit:invocation`` element in the ``infrastructure`` element. The second part is the ``phpunit:outcome`` element. It is carried by the last event of the logfile, which finishes the node for the test run:

.. code-block:: xml

    <?xml version="1.0"?>
    <e:events xmlns="https://schemas.opentest4j.org/reporting/core/0.2.0" xmlns:e="https://schemas.opentest4j.org/reporting/events/0.2.0" xmlns:php="https://schema.phpunit.de/otr/php/0.1.0" xmlns:phpunit="https://schema.phpunit.de/otr/phpunit/0.7.0">
     <infrastructure>
      <!-- ... -->
      <php:phpVersion>8.5.5</php:phpVersion>
      <php:threadModel>NTS</php:threadModel>
      <phpunit:randomSeed>1764842400</phpunit:randomSeed>
      <phpunit:invocation version="14.0.0" workingDirectory="/path/to/project" time="2027-02-05T10:00:00.000000Z">
       <phpunit:phar path="/path/to/project/tools/phpunit" sha256="..."/>
       <phpunit:argument>--log-otr</phpunit:argument>
       <phpunit:argument>build/otr.xml</phpunit:argument>
       <phpunit:configurationFile path="/path/to/project/phpunit.xml" sha256="..."/>
       <phpunit:bootstrap path="/path/to/project/tests/bootstrap.php"/>
       <phpunit:extension className="Vendor\Extension\Bootstrap"/>
      </phpunit:invocation>
     </infrastructure>
     <e:started id="0" name="PHPUnit" time="2027-02-05T10:00:00.000000Z"/>
     <e:started id="1" parentId="0" name="/path/to/project/phpunit.xml" time="2027-02-05T10:00:00.100000Z"/>
     <!-- the events for the test suites and the tests -->
     <e:finished id="1" time="2027-02-05T10:00:01.900000Z">
      <!-- ... -->
     </e:finished>
     <e:finished id="0" time="2027-02-05T10:00:02.000000Z">
      <attachments>
       <phpunit:outcome status="completed" shellExitCode="1" time="2027-02-05T10:00:02.000000Z" duration="1.800">
        <phpunit:tests run="12" assertions="30" errored="0" failed="0" skipped="1" incomplete="0" risky="1"/>
        <phpunit:issuesTriggeredByTests errors="0" deprecations="2" notices="0" warnings="0" phpunitErrors="0" phpunitDeprecations="0" phpunitNotices="0" phpunitWarnings="0"/>
        <phpunit:issuesTriggeredByTestRunner errors="0" deprecations="0" notices="0" warnings="0" phpunitErrors="0" phpunitDeprecations="0" phpunitNotices="0" phpunitWarnings="1"/>
       </phpunit:outcome>
      </attachments>
     </e:finished>
    </e:events>

The node for the test run has the id ``0`` and the name ``PHPUnit``. It is started right after the ``infrastructure`` element and it is the parent of the nodes for the outermost test suites. The ids of the nodes for test suites and tests are positive integers.

The ``phpunit:phar`` and ``phpunit:configurationFile`` elements are only present when PHPUnit is run from a PHAR and when an XML configuration file is used, respectively. Their ``sha256`` attribute is left out when the checksum of the file cannot be calculated. There is one ``phpunit:argument`` element for each argument, one ``phpunit:bootstrap`` element for each bootstrap script, and one ``phpunit:extension`` element for the bootstrap class of each extension.

The ``phpunit:randomSeed`` element is the random seed of the test run (see :ref:`textui.random-numbers`). It is always written. When no seed is configured, it is derived from the current time. PHPUnit only seeds random number generators with it when the runtime information shows the seed. The examples of :ref:`properties <property-based-testing>` are generated from it either way.

The ``phpunit:outcome`` element of a test run that was stopped has a ``stoppedBy`` attribute, for instance ``stoppedBy="failure"``. The ``duration`` attribute is the time it took to run the tests, in seconds. It does not include the time it took to load the bootstrap script and the test suite or to generate code coverage reports, which is why it is smaller than the difference between the two times of the receipt.

The first part of the receipt is written to the logfile, together with the start of the node for the test run, before the bootstrap script is loaded. The logfile of a test run that a bootstrap script, an extension, or a test ends therefore says what was run.

PHPUnit completes the logfile of a test run that does not reach its end, when the PHP process ends although PHPUnit did not end it, when an error occurs inside PHPUnit, when a second interrupt signal ends the test run at once, and when the test run is stopped because it did not end after its time limit was exceeded (see :ref:`textui.time-limit.test-run-that-does-not-end`). The test that was running, when there was one, and the test suites that are not finished are finished with the status ``ABORTED`` and a reason, unless something more severe is known about them, for instance that a method that is called before the first test of a test class errored. The ``phpunit:outcome`` element is then written with the status ``ended-prematurely``, ``crashed``, ``interrupted``, or ``time-limit-exceeded``, and its first child element is a ``phpunit:reason`` element that says why the test run did not reach its end:

.. code-block:: xml

    <e:finished id="2" time="2027-02-05T10:00:01.793801Z">
     <result status="ABORTED">
      <reason>Fatal error: Premature end of PHP process when running ExampleTest::testSomething.</reason>
     </result>
    </e:finished>
    <e:finished id="1" time="2027-02-05T10:00:01.793801Z">
     <result status="ABORTED">
      <reason>Fatal error: Premature end of PHP process when running ExampleTest::testSomething.</reason>
     </result>
    </e:finished>
    <e:finished id="0" time="2027-02-05T10:00:01.793801Z">
     <attachments>
      <phpunit:outcome status="ended-prematurely" shellExitCode="2" time="2027-02-05T10:00:01.793801Z" duration="0.800">
       <phpunit:reason>Fatal error: Premature end of PHP process when running ExampleTest::testSomething.</phpunit:reason>
       ...
      </phpunit:outcome>
     </attachments>
    </e:finished>

A node that is finished this way has no ``phpunit:resourceUsage`` element, because its resource usage was not measured.

No node is reported as aborted when the test run ended while no test suite was running, for instance because a bootstrap script called ``exit()`` or because PHP raised an error that ends the process while a code coverage report was written. The ``phpunit:reason`` element of the ``phpunit:outcome`` element is then the only place in the logfile that says why the test run did not reach its end.

The logfile of a test run that PHPUnit does not start, for instance because a bootstrap script cannot be loaded, is a complete document as well. The node for the test run is its only node. The ``phpunit:outcome`` element has the status ``not-started``, and its first child element is a ``phpunit:reason`` element that says why the test run was not started:

.. code-block:: xml

    <e:started id="0" name="PHPUnit" time="2027-02-05T10:00:00.000000Z"/>
    <e:finished id="0" time="2027-02-05T10:00:00.010000Z">
     <attachments>
      <phpunit:outcome status="not-started" shellExitCode="2" time="2027-02-05T10:00:00.010000Z" duration="0.000">
       <phpunit:reason>Cannot open bootstrap script &quot;tests/bootstrap.php&quot;</phpunit:reason>
       <phpunit:tests run="0" assertions="0" errored="0" failed="0" skipped="0" incomplete="0" risky="0"/>
       ...
      </phpunit:outcome>
     </attachments>
    </e:finished>

The ``phpunit:reason`` element is only present for a test run that was not started or that did not reach its end. A test run that was interrupted by a single signal, or that ended without having to be stopped after its time limit was exceeded, reached its end and has no ``phpunit:reason`` element. The reason is the message that is printed, and that is an observation in the result of the test run in JSON format (see :ref:`textui.json`). For a test run during which an error occurred inside PHPUnit, the reason is ``An error occurred inside PHPUnit:`` followed by the message of that error, without the location and the stack trace that are printed.

Only a logfile that PHPUnit did not get to complete, for instance because the process was killed with ``SIGKILL``, ends after its last event, without the ``phpunit:outcome`` element. Such a logfile is not a well-formed XML document, because its root element is not closed.

The elements of the receipt are in the namespace ``https://schema.phpunit.de/otr/phpunit/0.7.0``. A logfile with a receipt validates against the schemas of the Open Test Reporting format.


.. _textui.receipt.compact:

In the compact output
---------------------

Both parts of the receipt are printed as the last record of the compact output (see :ref:`textui.output.alternative-formats.compact`):

.. parsed-literal::

    OK (12 tests, 30 assertions, 2 deprecations, 1 PHPUnit warning, 1 skipped, 1 risky)

    --- RECEIPT
    PHAR: tools/phpunit (SHA-256: ...)
    Arguments: --compact
    Working directory: /path/to/project
    Configuration: phpunit.xml (SHA-256: ...)
    Bootstrap: tests/bootstrap.php
    Extensions: Vendor\\Extension\\Bootstrap
    Started: 2027-02-05T10:00:00+00:00
    Ended: 2027-02-05T10:00:02+00:00 (completed)
    Duration: 1.800 seconds
    Shell exit code: 1
    Tests: 12 run, 30 assertions, 1 skipped, 1 risky
    Issues triggered by tests: 2 deprecations
    Issues triggered by the test runner: 1 PHPUnit warning

The versions of PHPUnit and PHP are not lines of the record: they are what the compact output begins with, and the record is only printed when they are printed as well. This is also the case for a test run that is not started and for a test run that ends before tests are executed: the versions are then printed right before the records that say so. The ``PHAR`` line is only printed when PHPUnit is run from a PHAR.

Each line of the record has a label and a value:

- A line that has no value is not printed. The record of a test run without an XML configuration file, a bootstrap script, or an extension has no ``Configuration``, ``Bootstrap``, or ``Extensions`` line, and the record of a test run without issues has neither of the two ``Issues`` lines.
- The path of a file inside the working directory is relative to the working directory. The path of any other file is printed as it is, which makes a file outside the working directory stand out. Arguments are not changed.
- An argument that is not made of characters that are safe in every shell is enclosed in single quotes, so that it can be told where one argument ends and where the next one begins.
- Times are in UTC.
- How the test run ended is printed in parentheses after the time at which it ended. For a test run that was stopped, this names the option that stopped it, for instance ``(stopped by --stop-on-failure)``.
- The duration is the time it took to run the tests, in seconds.
- A number of tests or issues that is zero is not printed, with the exception of the number of tests run and the number of assertions.
- Control characters and line breaks in a value are made visible, so that a value cannot be mistaken for another line of the record.

A test run that ends prematurely because the PHP process ends while a bootstrap script, an extension, or the test suite is loaded, while tests are executed, or while the result of the test run is reported, prints the record as well. What the test that was running had printed, and the message that says that the PHP process ended, are printed as records before it:

.. parsed-literal::

    --- OUTPUT
      output of the test that was running

    --- ENDED PREMATURELY
      Fatal error: Premature end of PHP process when running ExampleTest::testSomething.

    --- RECEIPT
    Arguments: --compact
    Working directory: /path/to/project
    Started: 2027-02-05T10:00:00+00:00
    Ended: 2027-02-05T10:00:01+00:00 (ended-prematurely)
    Duration: 0.800 seconds
    Shell exit code: 2
    Tests: 7 run, 12 assertions

There is no summary line for such a test run.

The same is done when an error occurs inside PHPUnit and when a second interrupt signal ends the test run at once. The record that precedes the receipt is then ``--- CRASHED``, with the message and the stack trace of the error, or ``--- INTERRUPTED``, and the receipt has the status ``crashed`` or ``interrupted``.

A test run that PHPUnit does not start prints the record as well. The reason for which it is not started is printed as a record before it:

.. parsed-literal::

    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.5

    --- NOT STARTED
      Cache directory "/path/to/project/.phpunit.cache" cannot be written to

    --- RECEIPT
    Arguments: --compact
    Working directory: /path/to/project
    Configuration: phpunit.xml (SHA-256: ...)
    Started: 2027-02-05T10:00:00+00:00
    Ended: 2027-02-05T10:00:00+00:00 (not-started)
    Duration: 0.000 seconds
    Shell exit code: 2
    Tests: 0 run, 0 assertions

This is all that is printed for such a test run: there is no summary line. ``--details-limit`` limits the reason as it limits every other message (see :ref:`textui.output.alternative-formats.details-limit`). A path that is part of the reason is printed as it was configured: a path from the XML configuration file is absolute, a path that was passed on the command-line is printed as it was passed.

There is one exception. A test run that is not started because a code coverage report is requested and code coverage cannot be collected has no ``NOT STARTED`` record. PHPUnit reports the reason as a test runner warning in this case, so the output is that of a test run for which no test was run: ``No tests executed!`` is followed by a ``PHPUNIT TEST RUNNER WARNING`` record with the reason and by the receipt of the test run, which has the status ``not-started``.

A test run that does not reach its end for another reason does not print the record (see :ref:`textui.receipt.limitations`).

The record is not printed when an extension replaces the output of the test results.


.. _textui.receipt.json:

In the result of the test run in JSON format
--------------------------------------------

The document that ``--json`` and ``--log-json`` write contains both parts of the receipt as ``invocation`` and ``outcome``, together with the numbers of tests (see :ref:`textui.json.invocation-and-outcome`). Instead of the numbers of issues, it lists each issue as an observation that says whether it was triggered by a test or by the test runner (see :ref:`textui.json.observations`).

Unlike the Open Test Reporting XML logfile, the document is written as a whole. It is also written, with the status ``ended-prematurely``, when the PHP process ends while a bootstrap script, an extension, or the test suite is loaded, while tests are executed, or while the result of the test run is reported. A test run that does not reach its end for another reason leaves no part of it (see :ref:`textui.json.limitations`).


.. _textui.receipt.limitations:

Limitations
-----------

The receipt is not a signature
    The receipt is written by the process that runs the test code, into a file and a stream that the test code can write to as well. It makes a result checkable; it does not make it tamper-proof. In the compact output, a message or the output of a test that PHPUnit prints as part of a record is indented and cannot imitate the receipt, which begins in the first column. Code that writes to the standard output stream without PHPUnit noticing, for instance using ``fwrite(STDOUT, ...)``, can.

A test run that does not reach its end does not always have a complete receipt
    When the PHP process ends while a bootstrap script, an extension, or the test suite is loaded, while tests are executed, or while the result of the test run is reported, because of ``exit()`` or of an error that ends the process, the compact output and the result of the test run in JSON format have a complete receipt with the status ``ended-prematurely``. This includes an error that ends the process after the tests have been executed, for instance because writing a code coverage report exhausts the memory limit: the numbers of tests of such a receipt are complete, but the reports that were asked for may be missing. PHPUnit sets memory aside when a test run starts, so that it can write the receipt after the memory limit was exhausted. An error that occurs inside PHPUnit and a second interrupt signal do not keep the compact output and the result of the test run in JSON format from having a complete receipt either: its status is then ``crashed`` or ``interrupted``. The Open Test Reporting XML logfile is completed in all of these cases as well (see :ref:`textui.receipt.otr`).

    What remains are the cases in which PHPUnit does not get to write anything. ``SIGKILL`` ends the process before the second part is written, as does an interrupt signal (``SIGINT``) that PHPUnit does not handle (see :ref:`textui.receipt.status`) and an error that occurs inside PHPUnit before it knows what is run or while it writes the receipt. The Open Test Reporting XML logfile then ends after its last event. When the CLI options or the XML configuration file are invalid, PHPUnit exits before the logfile is opened. A tool therefore has to make sure that it does not read the logfile of an earlier test run, for instance by deleting it before it runs PHPUnit.

Commands that do not run tests leave a logfile without the second part
    When ``--log-otr`` is combined with an option that makes PHPUnit do something other than running tests, for instance ``--list-tests``, the logfile has the first part of the receipt only.

The receipt describes the test run, not individual tests
    The outcome of each test, the type of the throwable for a test that errored or failed, and the issues that a test triggered are reported by the events of the Open Test Reporting XML logfile.

The extensions are those that are configured
    The receipt names the bootstrap classes of the extensions before they are bootstrapped. When an extension cannot be bootstrapped, the test runner triggers a warning, which is counted in the second part.

Arguments are recorded as they were passed
    A command line that contains a secret puts that secret into the logfile and into the compact output.


.. _textui.json:

Result of the test run in JSON format
=====================================

The output that PHPUnit prints by default is meant to be read by a person. A program that runs PHPUnit, for instance a mutation testing tool, a CI integration, or an LLM-based coding assistant, needs something else: a small document with a fixed structure that says what was run, how the test run ended, and what went wrong, without having to interpret text.

PHPUnit can write the result of a test run as such a document in JSON format:

- ``--json`` replaces all output of PHPUnit with this document, which is written to standard output (see :ref:`textui.output.alternative-formats.json`)
- ``--log-json <file>`` writes this document to a file while the output of PHPUnit stays as it is (see :ref:`textui.logging`)
- the :ref:`\<json\> <appendixes.xml-configuration-file.logging.json>` element of the XML configuration file does the same as ``--log-json``

``--json`` and ``--log-json`` can be used together. The same document is then written to standard output and to the file, unless ``--details-limit`` is used: it only limits what is written to standard output (see :ref:`textui.output.alternative-formats.details-limit`).

The document has these properties:

- It is a single line. A consumer that reads it from a stream that also carries other output, for instance text that a bootstrap script prints, finds it as the last line, provided that the other output ends with a line break: PHPUnit does not print a line break in front of the document.
- It is the last thing that PHPUnit writes, after the shell exit code is known. Its presence does not by itself show that the test run reached its end: the document is also written for a test run that was not started and, where PHPUnit gets to write it, for a test run that did not reach its end. ``outcome.status`` tells these apart.
- Tests that passed are counted and not listed. The size of the document therefore does not depend on the size of the test suite when nothing went wrong.
- Everything that is not a test that simply passed is listed as an observation of its own. Nothing is reduced to the most severe outcome: a test that was skipped and whose ``tearDown()`` method then raised an exception has two observations.
- What is observed in the same way for more than one test, for instance the same failure for each data set of a data provider or the same exception in ``setUp()`` for each test of a test class, is listed once, together with these tests (see :ref:`textui.json.observations.more-than-one-test`). The size of the document therefore does not depend on the number of tests that one problem affects.
- Everything a consumer is meant to make a decision on is a value from a fixed list. No decision requires the text of a message to be interpreted.

This is the document for a test run in which all tests passed, formatted here for readability:

.. code-block:: json

    {
        "schemaVersion": 1,
        "invocation": {
            "version": "14.0.0",
            "php": "8.5.5",
            "workingDirectory": "/path/to/project",
            "time": "2027-02-05T10:00:00.123456Z",
            "arguments": ["--json"],
            "configurationFile": {
                "path": "phpunit.xml",
                "sha256": "..."
            },
            "bootstrap": ["tests/bootstrap.php"],
            "extensions": []
        },
        "outcome": {
            "status": "completed",
            "shellExitCode": 0,
            "time": "2027-02-05T10:00:02.654321Z",
            "duration": 2.531
        },
        "tests": {
            "selected": 1002,
            "run": 1002,
            "passed": 1002,
            "failed": 0,
            "errored": 0,
            "skipped": 0,
            "incomplete": 0,
            "risky": 0,
            "assertions": 2417
        },
        "observations": []
    }


.. _textui.json.invocation-and-outcome:

What was run and how the test run ended
---------------------------------------

``invocation`` and ``outcome`` are the two parts of the receipt of the test run (see :ref:`textui.receipt`).

``invocation``

    ``version`` and ``php`` are the versions of PHPUnit and PHP. ``workingDirectory``, ``arguments``, and ``bootstrap`` are recorded as described for the receipt. The path of a file inside the working directory is relative to the working directory, here and in ``observations`` (see :ref:`textui.json.paths`). ``time`` is the time at which the test run started, in UTC. ``phar`` (with ``path`` and ``sha256``) is present when PHPUnit is run from a PHAR, ``configurationFile`` (with ``path`` and ``sha256``) when an XML configuration file is used; ``sha256`` is left out when the checksum cannot be calculated. Each entry of ``extensions`` has ``className``, for the bootstrap class of an extension.

``outcome``

    ``status`` is how the test run ended (see :ref:`textui.receipt.status`). ``shellExitCode`` is the shell exit code (see :ref:`textui.exit-codes`). ``time`` is the time at which the test run ended, in UTC. ``duration`` is the time it took to run the tests, in seconds; it does not include the time it took to load the bootstrap script and the test suite.

    When ``status`` is ``stopped``, then ``stoppedBy`` names the ``--stop-on-*`` option that ended the test run: ``defect``, ``error``, ``failure``, ``warning``, ``risky``, ``deprecation``, ``notice``, ``incomplete``, or ``skipped``.

``tests``

    ``selected`` is the number of tests that were selected to be run, after filters were applied. It is known when the execution of the tests starts and is therefore ``0`` for a test run that was not started and for a test run that did not get that far. ``run``, ``failed``, ``errored``, ``skipped``, ``incomplete``, ``risky``, and ``assertions`` are the numbers of the receipt. ``passed`` is the number of tests that passed; a test that passed can have triggered an issue or be considered risky.

A shell exit code of ``0`` does not show that the selected tests were run and passed: it is also the shell exit code of a test run in which every test was skipped. This does:

.. code-block:: text

    outcome.status == "completed" and tests.selected > 0 and tests.passed == tests.selected


.. _textui.json.observations:

Observations
------------

Each element of ``observations`` is an object. These keys are always present:

``kind``

    What was observed (see :ref:`textui.json.observations.kinds`).

``origin``

    ``test`` when a test, a test class, or a hook method is the origin and ``test-runner`` when the test run itself is, for instance a warning about the configuration or an issue that was triggered while no test was running.

``failsRun``

    ``true`` when this observation makes the test run unsuccessful, that is when it makes the shell exit code different from ``0``. The ``--fail-on-*`` and ``--do-not-fail-on-*`` options and their counterparts in the XML configuration file are taken into account. A consumer does not have to know how PHPUnit is configured to tell which of several observations is the reason for the shell exit code.

These keys are present when they apply:

``phase``

    When in the life cycle of a test, or of the test run, the observation was made (see :ref:`textui.json.observations.phases`).

``hookMethod``

    The hook method, such as ``setUp()`` or a method with the ``#[Before]`` attribute, that raised the throwable, in the form ``Class::method``. The class is the one that declares the method. This is not the test class when the test class inherits the method. It is only present for an error or a failure of a hook method: a test that is skipped or marked incomplete in a hook method has the ``phase`` of that hook method, but no ``hookMethod``.

``test``

    The test: its ``id``, which is the identifier that ``--list-test-ids`` prints and ``--run-test-id`` accepts (see :ref:`textui.selecting-tests.test-id`), the ``file`` it is declared in, and for a test method the ``line`` at which it is declared. When the observation stands for more than one test, this is the first of them (see :ref:`textui.json.observations.more-than-one-test`).

``testClass``

    The test class, for an observation that concerns all tests of a test class: a hook method that is called before the first or after the last test of the class, or a test class that is skipped as a whole. ``numberOfTests`` is then the number of tests of a test class that is skipped. When the observation stands for more than one test class, ``testClass`` is the first of them and ``numberOfTests`` is the number of tests of all of them (see :ref:`textui.json.observations.more-than-one-test`).

``throwable``

    ``class`` is the name of the class of the throwable. ``type`` is one of:

    - ``assertion``: an assertion failed
    - ``exception``: an exception was raised
    - ``error``: PHP raised an error, that is an instance of ``Error`` such as ``TypeError`` or ``DivisionByZeroError``
    - ``triggered-error``: the test triggered ``E_USER_ERROR``

    ``previous`` lists the ``class`` and ``message`` of the previous throwables, when there are any.

``message``, ``file``, ``line``, ``trace``, ``diff``

    The message, where it was raised or triggered, the stack trace as a list of ``file:line`` strings, and for a failed comparison the difference between expected and actual value. These are meant for the person, or the assistant, that has to fix the problem. The path of a file inside the working directory is relative to the working directory (see :ref:`textui.json.paths`).

``childProcess``

    How the child process ended that ran a test in isolation, when it did not end the way it should (see :ref:`textui.json.observations.child-process`).

``truncated``

    What ``--details-limit`` cut in the output of ``--json`` (see :ref:`textui.output.alternative-formats.details-limit`): for each of ``message``, ``diff``, and ``trace`` that was cut, how long it was. This is a number of characters for ``message`` and ``diff`` and a number of frames for ``trace``. An element of ``previous`` whose ``message`` was cut has a ``truncated`` key of its own. The key is left out when nothing was cut.

``count``, ``tests``, ``triggers``

    For an issue that was triggered by tests: how often it was triggered, the identifiers of the tests that triggered it, and for a deprecation by which code it was triggered (``self``, ``direct``, ``indirect``, or ``unknown``; see :ref:`error-handling`). The same issue, that is the same message triggered at the same location, is listed once. ``triggers`` is a list, for instance ``["self"]``.

    An issue with ``origin`` ``test-runner`` has neither ``count`` nor ``tests``, and it is listed each time it is triggered. A deprecation with this origin has ``triggers``.

    For an observation that has ``test``, ``count`` and ``tests`` are present when the observation stands for more than one observation: how many, and the identifiers of the tests they were made for (see :ref:`textui.json.observations.more-than-one-test`).

``testClasses``

    For an observation that has ``testClass`` and that stands for more than one observation: the test classes these observations were made for. ``count`` is then present as well.

``scope``, ``limit``

    For an exceeded time limit: ``test`` or ``test-run``, and the time limit in seconds.

This is the observation for an assertion that failed in ``setUp()``:

.. code-block:: json

    {
        "kind": "failure",
        "origin": "test",
        "phase": "before-test-method",
        "hookMethod": "ExampleTest::setUp",
        "failsRun": true,
        "test": {
            "id": "ExampleTest::testOne",
            "file": "tests/ExampleTest.php",
            "line": 23
        },
        "throwable": {
            "class": "PHPUnit\\Framework\\ExpectationFailedException",
            "type": "assertion"
        },
        "message": "Failed asserting that false is true.",
        "file": "tests/ExampleTest.php",
        "line": 20,
        "trace": ["tests/ExampleTest.php:20"]
    }


.. _textui.json.observations.kinds:

Kinds of observations
^^^^^^^^^^^^^^^^^^^^^

``failure``

    An assertion failed, in a test or in a hook method.

``error``

    A throwable that is not a failed assertion was raised, in a test or in a hook method, or a test could not be run, for instance because a test it depends on does not exist. With ``origin`` ``test-runner``, the test run could not be started (see :ref:`textui.json.observations.phases`).

``skipped``, ``incomplete``

    A test, or a test class as a whole, was skipped, or a test was marked incomplete.

``risky``

    A test was considered risky (see :ref:`risky-tests`).

``time-limit-exceeded``

    With ``scope`` ``test``, a test was aborted because it ran for longer than its time limit (see :ref:`risky-tests.test-execution-timeout`). Such a test is considered risky and is counted as risky, but it is listed with this kind and not as ``risky``, so that a test that was not run to its end can be told apart from a test that, for instance, did not perform an assertion. With ``scope`` ``test-run``, the time limit for the test run that is configured with ``--timeout`` was exceeded (see :ref:`textui.time-limit`).

``no-tests``

    No test was selected.

``crash``

    An error occurred inside PHPUnit. ``throwable``, ``message``, ``file``, ``line``, and ``trace`` describe the error. The ``status`` of the test run is then ``crashed``.

``premature-end``

    The PHP process ended before the test run did, and it was not PHPUnit that ended it. With ``origin`` ``test``, a test was running: ``test`` is that test and ``phase`` is the phase it was in. With ``origin`` ``test-runner``, no test was running: a bootstrap script, an extension, a data provider, or a method that is called before the first test of a test class called ``exit()``, for instance (see :ref:`textui.json.observations.phases`). The ``status`` of the test run is then ``ended-prematurely``.

``child-process-ended-abnormally``

    A test that was run in isolation returned its result and the child process then did not end the way it should (see :ref:`textui.json.observations.child-process`).

``deprecation``, ``notice``, ``warning``, ``triggered-error``

    ``E_USER_DEPRECATED``, ``E_USER_NOTICE``, ``E_USER_WARNING``, or ``E_USER_ERROR`` was triggered.

``php-deprecation``, ``php-notice``, ``php-warning``

    PHP triggered ``E_DEPRECATED``, ``E_NOTICE``, or ``E_WARNING``.

``phpunit-deprecation``, ``phpunit-notice``, ``phpunit-warning``, ``phpunit-error``

    PHPUnit reported a deprecation, a notice, a warning, or an error. With ``origin`` ``test``, it concerns a test, for instance a test method whose data provider is invalid, which is a ``phpunit-error``. With ``origin`` ``test-runner``, it concerns the test run, for instance a logfile that cannot be written.

Issues that are ignored by a baseline, and issues that are filtered, for instance because they are suppressed, are not listed, just as they do not affect the shell exit code (see :ref:`error-handling`).


.. _textui.json.observations.phases:

Phases
^^^^^^

For an observation with ``origin`` ``test``, ``phase`` is one of:

- ``before-first-test-method``: a method that is called before the first test of a test class, such as ``setUpBeforeClass()``
- ``before-test-method``: a method that is called before each test, such as ``setUp()``
- ``pre-condition``: a method with the ``#[PreCondition]`` attribute
- ``test``: the test method itself as well as what PHPUnit verifies for it after it returned: an expected exception, the expectations of mock objects, and expected output
- ``post-condition``: a method with the ``#[PostCondition]`` attribute
- ``after-test-method``: a method that is called after each test, such as ``tearDown()``
- ``after-last-test-method``: a method that is called after the last test of a test class, such as ``tearDownAfterClass()``

The phase tells a test that rejected the behaviour of the code under test apart from a test that could not be prepared or cleaned up. It does not say why: a ``setUp()`` method can fail because the code under test changed or because a database is not available.

``phase`` is left out when it is not known, for instance for a test that is skipped because a test it depends on failed, or for the error that is reported when the child process of a test that is run in isolation did not return a result.

For an observation with ``origin`` ``test-runner`` and ``kind`` ``error``, ``phase`` is ``bootstrap`` when a bootstrap script could not be loaded and ``test-suite-loading`` when a test file does not exist or cannot be loaded. The ``status`` of the test run is then ``not-started``. A test run that is not started for another reason, for instance because the :ref:`cache directory <appendixes.xml-configuration-file.phpunit.cacheDirectory>` cannot be created or cannot be written to, has this ``status`` as well, and its observation does not have a ``phase``. There is one exception: a test run that is not started because a code coverage report is requested and code coverage cannot be collected has no observation of the kind ``error``. The reason is then an observation of the kind ``phpunit-warning``.

For an observation with ``origin`` ``test-runner`` and ``kind`` ``premature-end``, ``phase`` is ``bootstrap`` when the PHP process ended while a bootstrap script was loaded and ``test-suite-loading`` when it ended while the test suite was loaded, which is when test files are loaded and data providers are called. ``phase`` is left out when the PHP process ended while extensions were loaded, while tests were executed and no test was running, or while the result of the test run was reported.


.. _textui.json.observations.child-process:

Tests that are run in isolation
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

A test that is run in a separate process is reported as errored when its child process does not return a result that can be used, or when it writes to standard error. Such an error is not evidence that the test rejected the behaviour of the code under test. The observation for it therefore has ``childProcess``:

- ``exitCode``: the exit code of the child process, or ``null`` when it was terminated by a signal or when it is not known how it ended
- ``signal``: the signal that terminated the child process, or ``null``
- ``usableResult``: ``false`` when the child process did not return a result, or returned one that cannot be used
- ``stderr``: ``true`` when the child process wrote to standard error; PHPUnit then reports an error without looking at the result

``childProcess`` is also attached to the failure or error that a test reported when its child process then ended with an exit code other than ``0`` or was terminated by a signal.

When a test returned its result, did not fail or error, and its child process then ended with an exit code other than ``0`` or was terminated by a signal, for instance because of a shutdown function, then this does not change the outcome of the test. It is listed as an observation with the kind ``child-process-ended-abnormally`` that does not make the test run unsuccessful.


.. _textui.json.observations.more-than-one-test:

Observations for more than one test or test class
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

One problem commonly affects more than one test. A test method that uses a data provider is run once for each data set, and all of these tests fail in exactly the same way when something is wrong with the code under test. A ``setUp()`` or ``tearDown()`` method that raises an exception does so for every test of its test class.

What is observed in the same way for more than one test is therefore listed once. Two observations are the same when they do not differ in anything but the test: the kind, the phase, the hook method, the throwable, the message, the diff, and the stack trace are all identical. The observation that is listed is the one for the first of these tests. It has two more keys:

- ``count``: the number of observations it stands for
- ``tests``: the identifiers of the tests these observations were made for, in the order in which they were made

This is the observation for a ``tearDown()`` method that raises the same exception after each of three tests, two of which are data sets of the same test method:

.. code-block:: json

    {
        "kind": "error",
        "origin": "test",
        "phase": "after-test-method",
        "hookMethod": "ExampleTest::tearDown",
        "failsRun": true,
        "test": {
            "id": "ExampleTest::testOne#0",
            "file": "tests/ExampleTest.php",
            "line": 23
        },
        "count": 3,
        "tests": [
            "ExampleTest::testOne#0",
            "ExampleTest::testOne#name of data set",
            "ExampleTest::testTwo"
        ],
        "throwable": {
            "class": "RuntimeException",
            "type": "exception"
        },
        "message": "Cannot remove temporary directory",
        "file": "tests/ExampleTest.php",
        "line": 17,
        "trace": ["tests/ExampleTest.php:17"]
    }

The numbers in ``tests`` at the top of the document are not affected: three tests errored.

- An observation whose message, diff, or stack trace is different for each test is not the same as any other and is listed on its own. This is the case when the message contains a value of the data set. It is also the case for an assertion that fails in the test methods themselves, since the stack trace then has a different line for each test method; only the data sets of one test method have the same stack trace.
- This applies to every kind of observation that has ``test``, not only to failures and errors. Tests that are skipped with the same message, or that are considered risky for the same reason, are listed once as well, no matter which test class they belong to.
- The tests do not have to belong to the same test class. A test method that two test classes inherit from the same abstract test case class, and that fails in the same way for both of them, is listed once. So is an exception that a ``setUp()`` method raises that test classes inherit: ``hookMethod`` names the class that declares the method, and the stack trace does not have a line of the test classes.
- An observation that is made more than once in the same way for a single test is also listed once. ``tests`` then has one element and ``count`` is greater than one.
- The observation is listed where the first of the observations it stands for would be listed. The order of the observations therefore does not say in which order they were made for a single test.
- Observations are compared before ``--details-limit`` is applied (see :ref:`textui.output.alternative-formats.details-limit`).

What is observed in the same way for more than one test class is listed once as well. This concerns the observations that have ``testClass`` instead of ``test``: a hook method that is called before the first or after the last test of a test class, such as ``setUpBeforeClass()``, and a test class that is skipped as a whole. Such an observation has ``count`` and, instead of ``tests``, ``testClasses``:

.. code-block:: json

    {
        "kind": "error",
        "origin": "test",
        "phase": "before-first-test-method",
        "hookMethod": "DatabaseTestCase::setUpBeforeClass",
        "failsRun": true,
        "testClass": "FirstTest",
        "count": 2,
        "testClasses": ["FirstTest", "SecondTest"],
        "throwable": {
            "class": "RuntimeException",
            "type": "exception"
        },
        "message": "Cannot connect to database",
        "file": "tests/DatabaseTestCase.php",
        "line": 19,
        "trace": ["tests/DatabaseTestCase.php:19"]
    }

Test classes that are skipped as a whole with the same message are one observation, no matter how many tests they have. Its ``numberOfTests`` is the number of tests of all of these test classes; the number of tests of each of them is not part of the document.

``test`` describes the first test only. The ``file`` and the ``line`` of the other tests are not part of the document: their identifiers in ``tests`` name their test class and their test method, and they are what ``--run-test-id`` accepts (see :ref:`textui.selecting-tests.test-id`).

A consumer that needs to know which tests an observation was made for uses ``tests`` when it is present and the ``id`` of ``test`` otherwise. In the same way, it uses ``testClasses`` when it is present and ``testClass`` otherwise.


.. _textui.json.paths:

Paths
-----

The path of a file inside the working directory is recorded relative to the working directory, which ``invocation`` names as ``workingDirectory``. This applies to the ``path`` of ``phar`` and of ``configurationFile`` and to the entries of ``bootstrap`` in ``invocation``, and to the ``file`` of ``test``, to ``file``, and to each entry of ``trace`` of an observation.

The path of any other file is recorded as it is. This makes a file outside the working directory stand out, for instance a frame of a stack trace that names a file of a library that is not installed inside the project:

.. code-block:: json

    {
        "file": "src/Example.php",
        "line": 48,
        "trace": [
            "src/Example.php:48",
            "/usr/share/php/Library/Client.php:77",
            "tests/ExampleTest.php:20"
        ]
    }

Paths are compared as text. The filesystem is not asked whether two different paths lead to the same file.

The identifier of a test is not changed, also when it is a path, as the identifier of a PHPT test is: it is the identifier that ``--run-test-id`` accepts.

``arguments`` are not changed either.


.. _textui.json.compatibility:

Compatibility
-------------

``schemaVersion`` is incremented only when the format changes in a way that breaks a consumer that relies on the version it was written for. Keys can be added to the document, and values can be added to the lists of kinds and phases, without ``schemaVersion`` being incremented. A consumer should ignore a key it does not know and should treat a kind it does not know according to ``failsRun``.


.. _textui.json.limitations:

Limitations
-----------

A test run that does not reach its end does not always write the document
    When the PHP process ends while a bootstrap script, an extension, or the test suite is loaded, while tests are executed, or while the result of the test run is reported, because of ``exit()``, for instance, or because PHP raises an error that ends the process, the document is written with the status ``ended-prematurely`` and an observation of the kind ``premature-end``. What the test that was running had printed is in front of the document in the output of ``--json``; the document is still the last line. This includes ``exit(0)`` in a bootstrap script: the shell exit code is then ``2`` and not ``0``.

    This also holds after the tests have been executed, for instance when writing a code coverage report exhausts the memory limit. The numbers of tests of such a document are complete, but the reports that were asked for may be missing.

    The document is also written, with the status ``crashed`` and an observation of the kind ``crash``, when an error occurs inside PHPUnit, and with the status ``interrupted`` when a second interrupt signal ends the test run at once.

    ``SIGKILL`` ends the process before the document is written, as does an error that occurs inside PHPUnit before it knows what is run or while it writes the document. A consumer treats a missing document as a test run that has no result.

    A file that is the target of ``--log-json`` is opened, and emptied, before the bootstrap script is loaded. After a test run that did not reach its end, it is empty and does not hold the document of an earlier test run.

Code that runs after the document was written can change the shell exit code
    A shutdown function that is registered by a bootstrap script or by a test runs after PHPUnit wrote the document and can end the process with a shell exit code of its own. ``outcome.shellExitCode`` is the shell exit code that PHPUnit calculated. A consumer that compares it with the shell exit code of the process notices that something happened after the test run ended.

Invalid options and an invalid XML configuration file are reported as text
    When the CLI options or the XML configuration file are invalid, PHPUnit exits before it knows that the document was requested. It then prints a message and does not write the document, also when ``--json`` is used. The same is true for commands that do not run tests, for instance ``--list-tests``, and when PHPUnit prints its help because neither a test suite is configured nor a test is passed as an argument. A file that is the target of ``--log-json`` is emptied by such a command nevertheless.

Standard output is shared
    ``--json`` replaces the output of PHPUnit. It cannot keep a bootstrap script, an extension, or code that runs after the test run from writing to standard output. Because the document is a single line that is written last, such output is in front of the document and does not damage it, although it shares a line with the document when it does not end with a line break; output of a shutdown function is after it. A consumer that needs to be sure uses ``--log-json`` with a file.

The document is not a signature
    The document is written by the process that runs the test code, into a file or a stream that the test code can write to as well. It makes a result checkable; it does not make it tamper-proof.

The phase is not always known
    See :ref:`textui.json.observations.phases`. A problem that PHPUnit detects while it builds the test suite, for instance an invalid data provider, is listed as a ``phpunit-error`` or ``phpunit-warning`` and has no phase.

Tests that passed are not listed
    The document does not say which tests passed, how long a single test took, or what a test printed. The Open Test Reporting XML logfile reports each test (see :ref:`textui.logging`).

Only the final outcome of a test that is retried is listed
    What is observed during an attempt that is followed by another attempt is not listed (see :ref:`flaky-tests`).

Arguments are recorded as they are
    A command line that contains a secret puts that secret into the document. The document also contains the absolute path of the working directory, and the absolute path of every file outside of it that it refers to.


.. _textui.test-execution-order:

Test execution order
====================

By default, PHPUnit executes the tests of each test suite in the order in which it discovered them. The ``--order-by`` option changes that: it configures a pipeline of reordering stages that is applied to the tests of every test suite, one stage after another. The stages are applied in the order in which the values that configure them are written.

Order
-----

An order is a stage that sorts the tests of a test suite. Exactly one order can be configured:

``default``

    Tests are executed in the order in which they were discovered

``duration-ascending``

    Tests are ordered by duration, fastest test first. This requires the test run
    history (enabled by default, see ``--record-test-run-history``)

``duration-descending``

    Tests are ordered by duration, slowest test first. This requires the test run
    history

``modified-ascending``

    Tests are ordered by the time their source files were last modified, least
    recently modified test first

``modified-descending``

    Tests are ordered by the time their source files were last modified, most
    recently modified test first

``random``

    Tests are executed in random order. Use ``--random-seed`` to make the order
    reproducible (see :ref:`textui.random-numbers`)

``reverse``

    Tests are executed in reverse discovery order

``size-ascending``

    Tests are ordered by size (small, medium, large, unknown)

``size-descending``

    Tests are ordered by size in reverse (large, medium, small, unknown)

``default`` resets what the values written before it configured, including ``defects``. ``--order-by random,default`` therefore executes the tests in the order in which they were discovered, and ``--order-by random,default,reverse`` executes them in reverse discovery order. Using ``default`` together with an order like this does not count as configuring more than one order.

Configuring more than one order is an error, because sorting the tests again would discard the order that the previous sort established:

.. parsed-literal::

    $ ./tools/phpunit --order-by duration-ascending,reverse
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Cannot use more than one order for --order-by: "duration-ascending" and "reverse"

Using a value more than once and using a value that PHPUnit does not know are errors as well. The same rules apply to the ``executionOrder`` attribute in the XML configuration file: an XML configuration file that violates them cannot be loaded.

Ordering by modification time
-----------------------------

``--order-by modified-descending`` runs the tests you have worked on most recently first. Combined with ``--stop-on-failure``, this shortens the feedback loop while a new test is being written.

The source files of a test are the files a change to which can change what the test does: the file that declares the test class, the files that declare the classes it extends, and the files that declare the traits any of them use. The most recent modification among them decides, so modifying a base test class or a trait moves every test class that uses it to the front as well. For a PHPT test, the ``.phpt`` file is the test. A test suite is as new as the newest test it contains.

.. admonition:: Note

    The modification time of a file is not a record of who changed what: checking out a
    branch, cloning a repository, installing dependencies, and copying or deploying files
    all set it to the time of that operation. On a continuous integration server, where
    every file is usually written at the same time, this order is therefore meaningless.
    It is intended for local development and should not be configured in a project's XML
    configuration file.

    Many file systems store modification times with a resolution of one second, so files
    that were written during the same second are equally new. Tests that are equally new
    keep the order that they had before this stage was applied.

Running previously defective tests first
----------------------------------------

The order can be followed by ``defects``, for instance ``--order-by duration-ascending,defects``. This adds a second stage that moves the tests that were defective during the previous test run to the front, so that a defect is reached as fast as possible. Tests that are not moved to the front keep the order that the first stage established.

Because the stages are applied in the order in which they are written, ``defects`` has to be written after the order. With ``--order-by defects,duration-ascending``, the tests are sorted by duration after the defective tests have been moved to the front, and the defective tests do not stay at the front.

Only tests that errored or failed count as defects. A test that was skipped, that was marked as incomplete, or that triggered an issue is not moved to the front. A test suite counts as defective when at least one of the tests it contains counts as defective, so that defects are moved to the front through arbitrarily deeply nested test suites as well.

``--order-by defects`` can also be used on its own, without configuring an order.

.. admonition:: Note

    Ordering by defects and ordering by duration are based on the test run history.
    When the recording of the test run history is disabled, for instance using the
    ``--do-not-record-test-run-history`` CLI option or the ``recordTestRunHistory="false"``
    attribute in the XML configuration file, the tests cannot be ordered this way and PHPUnit
    emits a test runner warning:

    .. parsed-literal::

        Tests cannot be ordered by defects because recording of the test run history is disabled

    The tests are then executed in the order that the remaining stages, if any, lead to.

Resolving dependencies between tests
------------------------------------

Dependency resolution is the last stage of the pipeline: it reorders the tests of a test suite so that as many ``Depends*`` declarations as possible are satisfied. It is enabled by default and is controlled using the ``--resolve-dependencies`` and ``--ignore-dependencies`` CLI options, or the ``resolveDependencies`` attribute in the XML configuration file.

Because any stage that ran after it would undo the order it establishes, dependency resolution is always applied last.

Whether dependencies between tests are resolved does not depend on the value of ``--order-by`` or of the ``executionOrder`` attribute: ``default`` resets the stages that are configured using these, but it has no effect on dependency resolution.

Aliases
-------

Convenience aliases are available: ``--random-order`` (for ``--order-by random``) and ``--reverse-order`` (for ``--order-by reverse``).

.. parsed-literal::

    $ ./tools/phpunit --order-by random --random-seed 42
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.3
    Configuration: /path/to/project/phpunit.xml
    Random Seed:   42

    ..                                                                  2 / 2 (100%)

    Time: 00:00.077, Memory: 10.00 MB

    OK (2 tests, 2 assertions)

See :ref:`appendixes.cli-options.execution` for the complete reference.


.. _textui.random-numbers:

Random numbers
==============

A test that uses random numbers, for instance to generate test data, may fail for some of them only. To reproduce such a failure, the test has to get the same random numbers when it is run again. The ``--random-seed <N>`` option seeds PHP's random number generators with ``N``:

.. parsed-literal::

    $ ./tools/phpunit --random-seed 1234
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.3
    Configuration: /path/to/project/phpunit.xml
    Random Seed:   1234

    ..                                                                  2 / 2 (100%)

    Time: 00:00.077, Memory: 10.00 MB

    OK (2 tests, 2 assertions)

The random number generators are also seeded when the tests are run in random order (see :ref:`textui.test-execution-order`). Unless ``--random-seed`` is used, the current time is used as the seed in this case. The same seed is used for the random order and for the random numbers. Either way, PHPUnit shows the seed in the :ref:`runtime information <textui.output.runtime>`, so that it can be passed to ``--random-seed`` to run the tests with the same random numbers, and in the same random order, again. Otherwise, PHPUnit does not seed the random number generators.

The following random number generators are seeded:

* The Mt19937 random number generator that is used by ``mt_rand()``, ``rand()``, ``shuffle()``, ``str_shuffle()``, and ``array_rand()``
* The random number generator of the ``gmp`` extension, which is used by ``gmp_random_bits()`` and ``gmp_random_range()``, for instance, when this extension is loaded

The seed is also what the examples of :ref:`properties <property-based-testing>` are generated from. When a property is among the tests that are run, PHPUnit uses a seed, the current time unless ``--random-seed`` is used, and shows it in the runtime information, even when the tests are not run in random order. The ``--random-seed-from-git-commit`` option derives the seed from the Git commit that is checked out, so that all test runs of a commit use the same seed. See :ref:`property-based-testing.reproducing-failures.random-seed`.

``random_int()`` and ``random_bytes()`` use a cryptographically secure random number generator that cannot be seeded, and an object of the ``Random\Randomizer`` class uses the engine it was created with. They are not affected by the seed.

PHPUnit does not seed the random number generators only once. It seeds them again before each test, before the before-first-test methods of each test class, and before each data provider is called, using a seed that is derived from the seed of the test run and from the test, the test class, or the data provider, respectively. For a given seed, a test therefore gets the same random numbers, and a data provider provides the same data, regardless of which other tests are run, in which order the tests are run, and whether a test is run in a separate process. A test that failed can thus be run on its own with the seed of the test run in which it failed:

.. parsed-literal::

    $ ./tools/phpunit --random-seed 1234 --filter testSomething

Each repetition of a :ref:`repeated test <flaky-tests.repeating-tests>` and each attempt of a :ref:`retried test <flaky-tests.retrying-tests>` gets random numbers of its own, which are also the same for a given seed. The random number generators are not seeded for :ref:`PHPT tests <appendixes.phpt>`, which are run in a separate PHP process.

A seed only reproduces a test run with the same version of PHPUnit. Another version may run the tests in a different order, and may seed the random number generators differently, for the same seed.

When ``N`` is not a positive integer, ``--random-seed`` is ignored and PHPUnit emits a test runner warning.
