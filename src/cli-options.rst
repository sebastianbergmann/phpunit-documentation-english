

.. _appendixes.cli-options:

***********
CLI Options
***********

This appendix provides a reference overview of all command-line options supported by PHPUnit's test runner.


.. _appendixes.cli-options.configuration:

Configuration
=============

``--bootstrap <file>``
   Specifies a PHP script that is included before any tests are executed. This is typically used to set up autoloading or initialize the environment required by the test suite.

``-c``, ``--configuration <file>``
   Reads configuration from the specified XML file instead of the default ``phpunit.xml``. This allows you to maintain multiple configuration files for different testing scenarios.

``--no-configuration``
   Ignores the default ``phpunit.xml`` configuration file. Useful when you want to run tests without any XML-based configuration being applied.

``--extension <class>``
   Registers a test runner extension by specifying its bootstrap class. The extension will be loaded and activated for the current test run.

``--no-extensions``
   Prevents any test runner extensions from being registered. This disables all extensions, including those configured in the XML configuration file.

``--include-path <path(s)>``
   Prepends PHP's ``include_path`` with the given path or paths. Multiple paths can be specified, separated by the platform's path separator.

``-d <key[=value]>``
   Sets a ``php.ini`` configuration value for the duration of the test run. For boolean settings, the value can be omitted to set it to ``1``.

``--cache-directory <dir>``
   Specifies the directory where PHPUnit stores data between test suite runs. The following data is stored in this directory:

   - ``test-run-history``: Status and duration of each test from previous test suite runs (used for reordering tests based on previous defects or duration with the ``--order-by`` option, for instance)
   - ``code-coverage``: Results of static analysis of tested code and test code (only written when code coverage reporting is requested; significantly improves performance of code coverage analysis on subsequent runs)

   The directory is created when PHPUnit loads the configuration, also by an invocation that does not run tests. Tests are not run when the directory cannot be created or cannot be written to (see :ref:`appendixes.xml-configuration-file.phpunit.cacheDirectory`).

``--generate-configuration``
   Generates a ``phpunit.xml`` configuration file with suggested settings through an interactive wizard. This is a convenient way to bootstrap a new PHPUnit configuration.

``--migrate-configuration``
   Migrates an existing XML configuration file to the current format. This is useful after upgrading PHPUnit to a new major version that introduces configuration changes.

``--validate-configuration``
   Validates the XML configuration file against the XML schema definition for the current PHPUnit version and then exits. Validation errors are reported with the line numbers on which they occur.

``--show-effective-configuration``
   Shows the configuration that results from PHPUnit's built-in defaults, the XML configuration file, and the CLI options and arguments, and then exits. No code from the configuration is executed: the bootstrap script is not included, the PHP settings configured using the ``<php>`` element or the ``-d`` option are not applied, and neither extensions nor test files are loaded. The first two sections of the output list what a test run with this configuration executes and where it writes to. See :ref:`appendixes.configuration.show-effective-configuration`.

``--generate-baseline <file>``
   Generates a baseline file that records currently existing issues such as deprecations and warnings. This baseline can later be used to suppress known issues so that only new issues are reported.

``--use-baseline <file>``
   Uses a previously generated baseline file to suppress known issues during the test run. Issues recorded in the baseline will not be reported.

``--ignore-baseline``
   Ignores any configured baseline file, causing all issues to be reported regardless of whether they appear in the baseline.


.. _appendixes.cli-options.selection:

Selection
=========

``--all``
   Ignores test selection configured in the XML configuration file and runs all discovered tests. This overrides any ``<testsuites>`` filtering from the configuration.

``--list-suites``
   Lists all available test suites defined in the XML configuration file and then exits. No tests are executed.

``--testsuite <name>``
   Restricts test execution to the specified test suite or suites. Multiple suite names can be separated by commas.

``--exclude-testsuite <name>``
   Excludes the specified test suite or suites from the test run. Multiple suite names can be separated by commas.

``--list-groups``
   Lists all available test groups and then exits. No tests are executed.

``--group <name>``
   Only runs tests belonging to the specified group. This option can be used multiple times to select tests from more than one group. Names separated with ``+`` select the tests that are in all of the named groups: ``--group database+slow`` only runs the tests that are in the group ``database`` and in the group ``slow``. See :ref:`textui.selecting-tests.group`.

``--exclude-group <name>``
   Excludes tests belonging to the specified group from the test run. This option can be used multiple times to exclude tests from more than one group. Names separated with ``+`` exclude the tests that are in all of the named groups. See :ref:`textui.selecting-tests.group`.

``--covers <name>``
   Only runs tests that declare they intend to cover the specified class or function. This filters based on ``#[Covers*]`` attributes. This option can be used multiple times.

``--uses <name>``
   Only runs tests that declare they intend to use the specified class or function. This filters based on ``#[Uses*]`` attributes. This option can be used multiple times.

``--requires-php-extension <name>``
   Only runs tests that declare a requirement for the specified PHP extension. Tests without this requirement are skipped.

``--list-test-files``
   Lists all test files that would be executed and then exits. No tests are actually run.

``--list-test-ids``
   Lists all tests that would be executed as test IDs and then exits. A test ID is the fully qualified test name, for example ``PHPUnit\TestFixture\ExampleTest::testOne``. For tests with data sets, a ``#`` suffix is appended with the data set index or name, for example ``PHPUnit\TestFixture\ExampleTest::testOne#0`` or ``PHPUnit\TestFixture\ExampleTest::testOne#named data set``.

``--list-tests``
   Lists all tests that would be executed and then exits. Each test is shown with its fully qualified name.

``--list-tests-xml <file>``
   Lists all tests that would be executed in XML format and writes the output to the specified file. No tests are actually run.

``--filter <pattern>``
   Selects tests whose name matches ``<pattern>``. In addition to full PCRE regular expressions, a shortcut syntax is accepted for selecting individual data sets (``testFoo#3``, ``testFoo#1-3``, ``testFoo@named set``, ``testFoo#named set``). See :ref:`textui.selecting-tests.filter` for the full syntax.

``--exclude-filter <pattern>``
   The inverse of ``--filter``; accepts the same pattern syntax and removes matching tests from the run.

``--test-suffix <suffix>``
   Restricts test file discovery to files with the specified suffix. The defaults are ``Test.php`` and ``.phpt``. This option can be used multiple times.

``--test-files-file <file>``
   Only runs tests from the test files listed in the specified file, with one file path per line. This provides an explicit list of test files to execute.

``--run-test-id <test-id>``
   Only runs the single test identified by ``<test-id>``. Matching is strict and exact. A test ID is the fully qualified test name, for example ``PHPUnit\TestFixture\ExampleTest::testOne``. For tests with data sets, a ``#`` suffix is appended with the data set index or name, for example ``PHPUnit\TestFixture\ExampleTest::testOne#0`` or ``PHPUnit\TestFixture\ExampleTest::testOne#named data set``.

``--test-id-filter-file <file>``
   Only runs the tests listed by test ID in the specified file, with one test ID per line. A test ID is the fully qualified test name, for example ``PHPUnit\TestFixture\ExampleTest::testOne``.


.. _appendixes.cli-options.execution:

Execution
=========

``--process-isolation``
   Runs each test in a separate PHP process. This ensures complete isolation between tests but significantly increases execution time. The before-first-test and after-last-test methods, such as ``setUpBeforeClass()`` and ``tearDownAfterClass()``, are then called in each of these processes and not in the process of the test runner (see :ref:`fixtures.sharing-fixture.separate-processes`).

``--parallel <n>``
   Runs test classes in parallel using ``<n>`` worker processes. Use ``auto`` for ``<n>`` to use one worker process for each CPU core that is available. With ``--parallel 1``, the tests are run sequentially. A value that is neither a positive integer nor ``auto`` is ignored with a warning. This option has no XML configuration counterpart. See :ref:`parallel-test-execution`.

``--recycle-workers-after <n>``
   Replaces a worker process of a parallel test run with a new process after it has run ``<n>`` test classes. Use ``0`` to never replace a worker process. This option has no effect unless tests are run in parallel. This overrides the corresponding XML configuration setting. See :ref:`parallel-test-execution.workers.recycling`.

``--globals-backup``
   Backs up and restores the ``$GLOBALS`` superglobal before and after each test. This prevents tests from inadvertently affecting each other through global state.

   This option will be hard-deprecated in PHPUnit 14 and it will be removed in PHPUnit 15. See :ref:`fixtures.global-state` for what to use instead.

``--static-backup``
   Backs up and restores static properties of all classes before and after each test. This prevents tests from affecting each other through shared static state.

   This option will be hard-deprecated in PHPUnit 14 and it will be removed in PHPUnit 15. See :ref:`fixtures.global-state` for what to use instead.

``--strict-coverage``
   Enforces strict mode for code coverage metadata. Tests that execute code not declared in their ``#[Covers*]`` or ``#[Uses*]`` metadata will be marked as risky.

``--require-coverage-contribution``
   Marks tests as risky when they have code coverage targets but do not execute any line of the targeted code.

``--strict-global-state``
   Enforces strict checking of global state changes. Tests that modify global state (such as global variables, super-globals, or static properties) will be marked as risky.

   This option will be hard-deprecated in PHPUnit 14 and it will be removed in PHPUnit 15. See :ref:`fixtures.global-state` for what to use instead.

``--disallow-test-output``
   Marks tests that produce output (via ``echo``, ``print``, etc.) as risky. This helps ensure tests only communicate results through assertions.

``--enforce-time-limit``
   Enforces time limits on test execution based on test size. Small tests get 1 second, medium tests get 10 seconds, and large tests get 60 seconds by default.

``--default-time-limit <sec>``
   Sets the timeout in seconds for tests that have no declared size. This is used in conjunction with ``--enforce-time-limit``.

``--timeout <sec>``
   Stops the test run after the specified number of seconds of wall-clock time for the entire run, including bootstrapping and loading the test suite. When the limit is exceeded, no further tests are started, the logs are written, the result is printed, and PHPUnit exits with exit code ``124``. The process of a test that runs in a separate process, or of a PHPT test, that is running when the limit is exceeded is terminated. The test, before-first-test method, after-last-test method, data provider, or ``SKIPIF`` section of a PHPT test that is running in the test runner's process when the limit is exceeded is aborted. This requires the ``pcntl`` extension: when the time limit cannot be enforced because this extension is not available, as is the case on Windows, PHPUnit does not start the test run and exits with an error message and exit code ``2``. An aborted test is reported as an error. A test run that does not end by itself after the limit was exceeded is stopped. See :ref:`textui.time-limit`.

``--do-not-report-useless-tests``
   Suppresses reporting of useless tests. A test is considered useless if it does not perform any assertions.

``--stop-on-defect[=<n>]``
   Stops test execution after the first (or n-th) error, failure, warning, or risky test. Deprecations, notices, incomplete tests, and skipped tests do not count as defects for this option. When used without a value, execution stops after the first defect. When a threshold ``n`` is specified, execution stops after ``n`` defects have been encountered.

``--stop-on-error[=<n>]``
   Stops test execution after the first (or n-th) test that results in an error.

``--stop-on-failure[=<n>]``
   Stops test execution after the first (or n-th) test that results in a failure.

``--stop-on-warning[=<n>]``
   Stops test execution after the first (or n-th) test that triggers a warning.

``--stop-on-risky[=<n>]``
   Stops test execution after the first (or n-th) test that is considered risky.

``--stop-on-deprecation[=<n>]``
   Stops test execution after the first (or n-th) test that triggers a deprecation.

``--stop-on-notice[=<n>]``
   Stops test execution after the first (or n-th) test that triggers a notice.

``--stop-on-skipped[=<n>]``
   Stops test execution after the first (or n-th) skipped test.

``--stop-on-incomplete[=<n>]``
   Stops test execution after the first (or n-th) incomplete test.

``--fail-on-empty-test-suite``
   Causes PHPUnit to return a failure exit code when no tests were executed. This is useful in CI pipelines to detect misconfigured test suites.

``--fail-on-warning``
   Causes PHPUnit to return a failure exit code when any test triggers a warning.

``--fail-on-risky``
   Causes PHPUnit to return a failure exit code when any test is considered risky.

``--fail-on-deprecation``
   Causes PHPUnit to return a failure exit code when any test triggers a deprecation.

``--fail-on-self-deprecation``
   Causes PHPUnit to return a failure exit code when any test triggers a deprecation in first-party code. This option only takes effect when PHPUnit can identify how a deprecation was triggered. See :ref:`error-handling.failing-on-deprecations-by-trigger`.

``--fail-on-direct-deprecation``
   Causes PHPUnit to return a failure exit code when any test triggers a deprecation in third-party code that is called from first-party code. This option only takes effect when PHPUnit can identify how a deprecation was triggered. See :ref:`error-handling.failing-on-deprecations-by-trigger`.

``--fail-on-indirect-deprecation``
   Causes PHPUnit to return a failure exit code when any test triggers a deprecation in third-party code that is called from third-party code. This option only takes effect when PHPUnit can identify how a deprecation was triggered. See :ref:`error-handling.failing-on-deprecations-by-trigger`.

``--fail-on-phpunit-deprecation``
   Causes PHPUnit to return a failure exit code when a PHPUnit deprecation is triggered. PHPUnit deprecations relate to deprecated usage of PHPUnit's own API.

``--fail-on-phpunit-notice``
   Causes PHPUnit to return a failure exit code when a PHPUnit notice is triggered. PHPUnit notices are informational messages about PHPUnit-specific issues.

``--fail-on-phpunit-warning``
   Causes PHPUnit to return a failure exit code when a PHPUnit warning is triggered.

``--fail-on-notice``
   Causes PHPUnit to return a failure exit code when any test triggers a notice.

``--fail-on-skipped``
   Causes PHPUnit to return a failure exit code when any test is skipped.

``--fail-on-incomplete``
   Causes PHPUnit to return a failure exit code when any test is marked incomplete.

``--fail-on-all-issues``
   Causes PHPUnit to return a failure exit code when any issue is triggered. This is a shorthand that enables all ``--fail-on-*`` options at once. It takes precedence over the fine-grained ``failOn*`` attributes of the XML configuration file; only the ``--do-not-fail-on-*`` options can disable failing on a specific issue type when it is used.

``--do-not-fail-on-empty-test-suite``
   Disables the signaling of failure when no tests were run. This overrides the corresponding XML configuration setting.

``--do-not-fail-on-warning``
   Disables the signaling of failure when a warning is triggered. This overrides the corresponding XML configuration setting.

``--do-not-fail-on-risky``
   Disables the signaling of failure when a test is considered risky. This overrides the corresponding XML configuration setting.

``--do-not-fail-on-deprecation``
   Disables the signaling of failure when a deprecation is triggered. This overrides the corresponding XML configuration setting.

``--do-not-fail-on-self-deprecation``
   Disables the signaling of failure when a deprecation is triggered in first-party code, even when ``--fail-on-deprecation`` is used. This overrides the corresponding XML configuration setting. See :ref:`error-handling.failing-on-deprecations-by-trigger`.

``--do-not-fail-on-direct-deprecation``
   Disables the signaling of failure when a deprecation is triggered in third-party code that is called from first-party code, even when ``--fail-on-deprecation`` is used. This overrides the corresponding XML configuration setting. See :ref:`error-handling.failing-on-deprecations-by-trigger`.

``--do-not-fail-on-indirect-deprecation``
   Disables the signaling of failure when a deprecation is triggered in third-party code that is called from third-party code, even when ``--fail-on-deprecation`` is used. This overrides the corresponding XML configuration setting. See :ref:`error-handling.failing-on-deprecations-by-trigger`.

``--do-not-fail-on-phpunit-deprecation``
   Disables the signaling of failure when a PHPUnit deprecation is triggered. This overrides the corresponding XML configuration setting.

``--do-not-fail-on-phpunit-notice``
   Disables the signaling of failure when a PHPUnit notice is triggered. This overrides the corresponding XML configuration setting.

``--do-not-fail-on-phpunit-warning``
   Disables the signaling of failure when a PHPUnit warning is triggered. This overrides the corresponding XML configuration setting.

``--do-not-fail-on-notice``
   Disables the signaling of failure when a notice is triggered. This overrides the corresponding XML configuration setting.

``--do-not-fail-on-skipped``
   Disables the signaling of failure when a test is skipped. This overrides the corresponding XML configuration setting.

``--do-not-fail-on-incomplete``
   Disables the signaling of failure when a test is marked incomplete. This overrides the corresponding XML configuration setting.

``--record-test-run-history``
   Enables the recording of the status and duration of each test in the ``test-run-history`` file. The test run history is used by the ``--order-by defects``, ``--order-by duration-ascending``, and ``--order-by duration-descending`` options to reorder tests based on previous test suite runs, and to estimate how long running the tests will take (see :ref:`textui.output.runtime.estimate`).

``--do-not-record-test-run-history``
   Disables the recording of the status and duration of each test in the ``test-run-history`` file. This overrides the corresponding XML configuration setting. PHPUnit emits a test runner warning when this is combined with ``--order-by defects`` or ``--order-by duration-*``, as those cannot work without the test run history.

``--cache-test-index``
   Enables the caching of what PHPUnit learns about the tests in a test file when it loads the file in the ``test-index`` file in the cache directory. A test run that selects tests by group or by name uses this test index to not load the test files that cannot contribute a test. This overrides the corresponding XML configuration setting. See :ref:`appendixes.xml-configuration-file.phpunit.cacheTestIndex`.

``--do-not-cache-test-index``
   Disables the caching of the test index: it is neither used nor written. This overrides the corresponding XML configuration setting.

``--record-test-impact-data``
   Enables the recording of what each test depends on in the ``test-impact-data`` file in the cache directory. This requires a cache directory, a ``<source>`` element in the XML configuration file, and a code coverage driver. This overrides the corresponding XML configuration setting. Cannot be used together with ``--no-coverage``. See :ref:`test-impact-analysis.recording` for details.

``--do-not-record-test-impact-data``
   Disables the recording of test impact data, including test impact data that is derived from code coverage targets. This overrides the corresponding XML configuration settings.

``--derive-test-impact-data-from-coverage-targets``
   Derives the test impact data from the code coverage targets that the tests declare, instead of recording what the tests execute. This does not require a code coverage driver, but requires that code coverage metadata is required for all tests. This overrides the corresponding XML configuration setting. See :ref:`test-impact-analysis.coverage-targets` for details.

``--do-not-derive-test-impact-data-from-coverage-targets``
   Disables the derivation of test impact data from code coverage targets. This overrides the corresponding XML configuration setting.

``--list-tests-that-depend-on <file>``
   Lists the tests that are recorded as depending on ``<file>`` and then exits. No tests are executed. See :ref:`test-impact-analysis.explaining` for details.

``--only-impacted``
   Only runs the tests that can be affected by what changed since the test impact data was recorded. Every test is run when what was recorded cannot account for what changed. This requires a cache directory and the test run history. Cannot be used together with ``--impacted-by`` and ``--impacted-by-file``. See :ref:`test-impact-analysis.selecting` for details.

``--explain-impacted``
   Reports which tests can be affected by what changed, and why each of them would be run, and then exits. No tests are executed. Can be combined with ``--impacted-by`` and ``--impacted-by-file``. See :ref:`test-impact-analysis.explaining` for details.

``--impacted-by <path>``
   Only runs the tests that can be affected by a change to the file or directory ``<path>``. A relative path is resolved against the current working directory. This option can be used multiple times. See :ref:`test-impact-analysis.selecting.naming-what-changed` for details.

``--impacted-by-file <file>``
   Only runs the tests that can be affected by a change to the files and directories listed in ``<file>``, with one path per line. Use ``-`` to read the list from standard input. Can be combined with ``--impacted-by``.

``--warn-when-php-is-not-configured-for-development``
   Enables the triggering of a test runner warning when PHP is not configured for development (see :ref:`installation.configuring-php-for-development`). A warning is triggered for each PHP configuration setting that is not configured as recommended. This overrides the corresponding XML configuration setting.

``--do-not-warn-when-php-is-not-configured-for-development``
   Disables the triggering of a test runner warning when PHP is not configured for development. This overrides the corresponding XML configuration setting.

``--order-by <order>``
   Controls the order in which tests are executed. Accepted orders are ``default``, ``duration-ascending``, ``duration-descending``, ``modified-ascending``, ``modified-descending``, ``random``, ``reverse``, ``size-ascending``, and ``size-descending``. Exactly one order can be configured, configuring more than one is an error. ``default`` resets what the values written before it configured, including ``defects``, so ``--order-by random,default,reverse`` configures one order. The order may be followed by ``,defects`` to move the tests that errored or failed during the previous test run to the front, for instance ``--order-by duration-ascending,defects``. The values are applied in the order in which they are written, so ``defects`` has to be written after the order. ``--order-by defects`` can also be used without configuring an order. Using a value more than once and using a value that PHPUnit does not know are errors. This option has no effect on whether dependencies between tests are resolved, use ``--resolve-dependencies`` and ``--ignore-dependencies`` for that. See :ref:`textui.test-execution-order`.

``--resolve-dependencies``
   Reorders tests so that as many dependencies between them, expressed using the ``Depends*`` attributes, as possible are resolved. This is the default. This overrides the corresponding XML configuration setting.

``--ignore-dependencies``
   Does not reorder tests to resolve dependencies between them. This overrides the corresponding XML configuration setting.

``--random-order``
   Alias for ``--order-by random``.

``--random-seed <N>``
   Seeds PHP's random number generators, for instance the one that ``mt_rand()`` uses, with ``N``, uses ``N`` as the seed when tests are run in random order, and generates the examples of :ref:`properties <property-based-testing>` from ``N``. Using the same seed produces the same random numbers in a test, the same test order, and the same examples, which is useful for reproducing failures. ``N`` has to be a positive integer: PHPUnit warns about any other value and ignores the option. See :ref:`textui.random-numbers` and :ref:`property-based-testing.reproducing-failures.random-seed`.

``--random-seed-from-git-commit``
   Uses a seed that is derived from the Git commit that is checked out in the working directory, so that all test runs of the same commit use the same seed. The seed is used like the one of ``--random-seed``, which takes precedence when both options are used. PHPUnit emits a test runner warning and ignores this option when the commit cannot be determined. See :ref:`property-based-testing.reproducing-failures.random-seed`.

``--repeat <N>``
   Runs each eligible test ``N`` times, stopping at the first failure. This helps find flaky tests and stress-test stateful code. PHPT tests are repeated as well. See :ref:`flaky-tests.repeating-tests`. Mutually exclusive with ``--retry``.

``--retry <N>``
   Attempts each eligible test up to ``N`` times, stopping at the first success. This helps tolerate flaky tests that cannot be eliminated, while keeping them visible. PHPT tests are retried as well. See :ref:`flaky-tests.retrying-tests`. Mutually exclusive with ``--repeat``.

``--property-examples <N>``
   Checks each :ref:`property <property-based-testing>` that does not specify the number of its examples with ``N`` generated examples (default: ``100``). ``N`` has to be a positive integer. This overrides the corresponding XML configuration setting. See :ref:`property-based-testing.configuration`.

``--property-examples-multiplier <N>``
   Multiplies the number of examples of every property by ``N`` (default: ``1``), including the properties that specify the number of their examples with the ``#[Property]`` attribute. ``N`` has to be a positive integer. This overrides the corresponding XML configuration setting.

``--property-maximum-shrinking-attempts <N>``
   Makes at most ``N`` attempts to :ref:`shrink the counterexample <property-based-testing.falsified-properties.shrinking>` of a property that was falsified (default: ``1000``). ``0`` disables shrinking. This overrides the corresponding XML configuration setting.

``--reverse-order``
   Alias for ``--order-by reverse``.


.. _appendixes.cli-options.reporting:

Reporting
=========

``--colors=<flag>``
   Controls the use of colors in terminal output. Accepted values are ``never``, ``auto`` (uses colors when the terminal supports it), and ``always``.

``--columns <n>``
   Sets the number of columns to use for progress output. This controls the width of the progress bar displayed during test execution.

``--columns max``
   Uses the maximum number of columns available in the terminal for progress output.

``--diff-context <n>``
   Sets the number of context lines shown around changes in diffs (default: ``3``). When a test fails and PHPUnit displays the difference between the expected and actual values, this option controls how many unchanged lines are displayed before and after each change to provide context.

``--stderr``
   Writes output to STDERR instead of STDOUT. This can be useful when STDOUT is being redirected or captured.

``--no-progress``
   Disables the progress section of the default output (see :ref:`textui.output.progress`). Alternative output formats selected via ``--testdox``, ``--teamcity``, ``--compact``, or ``--debug`` are not affected by this option.

``--no-results``
   Disables the test results and summary sections of the default output (see :ref:`textui.output.test-results` and :ref:`textui.output.summary`). Alternative output formats selected via ``--testdox``, ``--teamcity``, ``--compact``, or ``--debug`` are not affected by this option.

``--no-output``
   Disables the default output of PHPUnit (runtime information, progress, test results, and summary). Alternative output formats selected via ``--testdox``, ``--teamcity``, ``--compact``, or ``--debug`` are not affected by this option and will still produce their own output.

``--display-incomplete``
   Displays details for incomplete tests in the test results. By default, only a count of incomplete tests is shown.

``--display-skipped``
   Displays details for skipped tests in the test results. By default, only a count of skipped tests is shown.

``--display-deprecations``
   Displays details for deprecations triggered by tests. This shows the deprecation messages along with their source location.

``--display-phpunit-deprecations``
   Displays details for PHPUnit deprecations in the test results.

``--display-phpunit-notices``
   Displays details for PHPUnit notices in the test results. These are informational messages from PHPUnit about potential configuration or usage issues.

``--display-errors``
   Displays details for errors triggered by tests. This includes PHP errors such as ``E_ERROR`` that occurred during test execution.

``--display-notices``
   Displays details for notices triggered by tests. This shows PHP notice messages along with their source location.

``--display-warnings``
   Displays details for warnings triggered by tests. This shows PHP warning messages along with their source location.

``--display-all-issues``
   Displays details for all types of issues. This is a shorthand that enables all ``--display-*`` options at once.

.. admonition:: Backward Compatibility

   Please note that if you use ``--display-all-issues`` then you opt in to
   printing additional issues in later versions of PHPUnit that will be put
   under the control of this CLI option. This is not considered to be a break of
   backward compatibility and rather the expected behaviour of this CLI option.

``--triggering-tests-limit <n>``
   Groups the tests that triggered an issue and limits the list printed for each issue to ``n`` entries (default: ``0``). This affects the details for deprecations, notices, warnings, and errors triggered by tests that are displayed using the ``--display-*`` options. Data sets of the same test method are listed as a single entry and, when there are still more test methods than ``n``, test methods are grouped by test class. Entries and issues are sorted by how often they were triggered. When ``0`` is used, all tests that triggered an issue are listed individually. ``n`` has to be a non-negative integer: PHPUnit exits with an error message for any other value. See :ref:`error-handling.triggering-tests-limit` for details.

``--display-property-statistics``
   Displays statistics of the examples of :ref:`properties <property-based-testing>`: how many examples each property was checked with, how many examples were rejected, how the examples were classified, and which values were observed. This overrides the corresponding XML configuration setting. See :ref:`property-based-testing.knowing-what-was-tested`.

``--reverse-list``
   Prints defects in reverse order. This shows the most recently encountered defects first, which can be useful for large test suites.

``--compact``
   Replaces the default progress and result output with a compact format that omits the progress section, the ``Time: ..., Memory: ...`` line, and color codes. By default only errors, failures, risky tests, and the errors and warnings reported by PHPUnit itself are shown in detail; the ``--display-*`` options can be used to include additional issues, which are otherwise only counted in the summary line. The last record of the compact output is the receipt of the test run, which records what was run, how the run ended, and how long it took to run the tests (see :ref:`textui.receipt`). Compact output can also be activated by setting the ``PHPUNIT_COMPACT_OUTPUT`` environment variable to ``1``. See :ref:`textui.output.alternative-formats.compact` for details.

``--json``
   Replaces all output of PHPUnit, including the runtime information, with the result of the test run as a single JSON document on a single line that is written to standard output (see :ref:`textui.json`). This is intended for programs that run PHPUnit and read the result. Cannot be combined with ``--compact``, ``--teamcity``, ``--testdox``, ``--testdox-summary``, ``--debug``, ``--no-output``, ``--no-progress``, ``--no-results``, or ``--stderr``: PHPUnit warns when it is, and the warning is listed in the document. To write the document to a file instead, use ``--log-json`` (see :ref:`appendixes.cli-options.logging`).

``--details-limit <n>``
   Limits each message, each stack trace, and the output of each test that the compact output (``--compact``) prints, and each message, diff, and stack trace of the result of the test run in JSON format that is the output of ``--json``, to ``n`` characters. What was cut is marked: by a line that reads ``[truncated by --details-limit: ...]`` in the compact output and by the ``truncated`` key of an observation in the JSON document. A logfile that is written using ``--log-json`` is not limited, and neither is the default output. ``n`` has to be a positive integer: PHPUnit warns about any other value and ignores the option. See :ref:`textui.output.alternative-formats.details-limit` for details.

``--teamcity``
   Replaces the default progress and result output with TeamCity format. This is used for integration with JetBrains TeamCity and other CI tools that support the TeamCity service message protocol.

``--testdox``
   Replaces the default result output with TestDox format. TestDox renders test method names as human-readable sentences, providing a behavior-driven view of the test suite. To write TestDox output to a file instead, use ``--testdox-html`` or ``--testdox-text`` (see :ref:`appendixes.cli-options.logging`).

``--testdox-summary``
   Repeats the TestDox output for tests that had errors, failures, or issues at the end of the test run. This provides a focused summary of problematic tests in TestDox format. Requires ``--testdox``.

``--debug``
   Replaces the default progress and result output with detailed debugging information. This shows event-by-event details of the test execution process.

``--with-telemetry``
   Includes telemetry information such as timing and memory usage in the debugging output. This option is used in conjunction with ``--debug`` or ``--log-events-text``.


.. _appendixes.cli-options.logging:

Logging
=======

``--log-json <file>``
   Writes the result of the test run as a single JSON document on a single line to the specified file. The document records what was run and how the test run ended and lists everything that is not a test that simply passed (see :ref:`textui.json`). To make the document the only output of PHPUnit, use ``--json`` instead.

``--log-junit <file>``
   Writes the test results in JUnit XML format to the specified file. This format is widely supported by CI/CD tools for test result reporting.

``--log-otr <file>``
   Writes the test results in Open Test Reporting XML format to the specified file. This is a newer, standardized format for test result reporting. The logfile contains the receipt of the test run, which records what was run and how the run ended (see :ref:`textui.receipt`).

``--include-git-information``
   Includes Git information (such as branch and commit hash) in the Open Test Reporting XML logfile. This helps associate test results with specific code versions.

``--log-teamcity <file>``
   Writes the test results in TeamCity format to the specified file. This is useful when you need TeamCity-formatted output in a log file while using a different console output format.

``--testdox-html <file>``
   Writes the test results in TestDox format as an HTML file. This produces a browsable, human-readable document of test behaviors. This option is intended for writing a report to a file; for TestDox-formatted console output use ``--testdox`` instead.

``--testdox-text <file>``
   Writes the test results in TestDox format as a plain text file. This produces a simple text document of test behaviors. This option is intended for writing a report to a file; for TestDox-formatted console output use ``--testdox`` instead.

``--log-events-text <file>``
   Streams all test runner events as plain text to the specified file. This provides a comprehensive log of every event that occurs during the test run. When combined with ``--with-telemetry``, timing and memory usage information is included for each event.

``--no-logging``
   Ignores all logging configured in the XML configuration file. No log files will be written regardless of XML configuration settings.


.. _appendixes.cli-options.code-coverage:

Code Coverage
=============

``--coverage-clover <file>``
   Writes the code coverage report in Clover XML format to the specified file. This format is supported by many CI tools and code quality platforms.

``--coverage-openclover <file>``
   Writes the code coverage report in OpenClover XML format to the specified file. OpenClover is the open-source continuation of the Clover format.

``--coverage-cobertura <file>``
   Writes the code coverage report in Cobertura XML format to the specified file. This format is commonly used by CI tools such as GitLab CI and Jenkins.

``--coverage-crap4j <file>``
   Writes the code coverage report in Crap4J XML format to the specified file. Crap4J combines code coverage with cyclomatic complexity to identify risky code.

``--coverage-html <dir>``
   Writes the code coverage report in HTML format to the specified directory. This produces a browsable report with line-by-line coverage highlighting.

``--without-class-view``
   Renders the code coverage report in HTML format without the class view. The class view shows code coverage information aggregated by classes, traits, and functions.

``--without-file-view``
   Renders the code coverage report in HTML format without the file view. The file view shows code coverage information organized by directories and files, including line-by-line coverage highlighting.

   The class view and the file view cannot both be disabled. When both ``--without-class-view`` and ``--without-file-view`` are used, PHPUnit emits a warning and renders both views.

``--coverage-jsonl <dir>``
   Writes the code coverage report in JSONL format to the specified directory. This format reports the code that is not covered, together with the mapping of tests to the code they execute, for consumption by tooling. See :ref:`code-coverage.jsonl-report`.

``--gaps-only``
   Limits the code coverage report in JSONL format to what is not covered: ``coverage.jsonl`` then has no record for a file that has nothing that is not covered, and does not list a method or function that is covered. This option only has an effect when a code coverage report in JSONL format is written. See :ref:`code-coverage.jsonl-report.gaps-only`.

``--coverage-php <file>``
   Writes serialized code coverage data to the specified file. This data can later be merged with other coverage data or processed programmatically.

``--coverage-text[=<file>]``
   Writes the code coverage report in plain text format. If a file is specified, the report is written there; otherwise it is written to standard output.

``--only-summary-for-coverage-text``
   When generating a text coverage report, only shows the summary without per-class details. This produces a more concise coverage overview.

``--show-uncovered-for-coverage-text``
   When generating a text coverage report, includes files that have no coverage at all. By default, completely uncovered files are omitted from the text report.

``--coverage-xml <dir>``
   Writes the code coverage report in XML format to the specified directory. This generates one XML file per source file along with an index file. For each line of code that was executed, this report records the tests that executed it as well as how often each of them executed it. Branch and path coverage are included when this data was collected (see :ref:`appendixes.xml-configuration-file.coverage.report.xml`).

``--exclude-source-from-xml-coverage``
   Excludes the ``<source>`` element from the XML coverage report. This reduces the size of the generated XML files by omitting source code.

``--warm-coverage-cache``
   Performs static analysis of tested code and test code ahead of time and stores the result in the ``code-coverage`` cache directory. Without this option, the static analysis that is needed for code coverage reporting is performed on the fly during the test suite run and the result is then stored in the cache.

``--coverage-filter <dir>``
   Adds the specified directory to the code coverage filter. Only files within filtered directories will be included in the coverage report.

``--branch-coverage``
   Enables branch coverage reporting in addition to line coverage. Branch coverage tracks which branches of the code have been executed. This requires a code coverage driver that supports branch coverage.

``--path-coverage``
   Enables path coverage reporting in addition to line coverage. Path coverage tracks which execution paths through the code have been tested, providing deeper insight than line coverage alone.

``--disable-coverage-ignore``
   Disables the ``@codeCoverageIgnore`` metadata. When this option is used, code annotated with coverage-ignore metadata will be included in the coverage report.

``--disable-coverage-targeting``
   Disables the attributes that :ref:`target units of code <code-coverage.targeting-units-of-code>`, such as ``CoversClass``, ``UsesClass``, and ``CoversNothing``. When this option is used, code coverage is collected for every test and is not limited to the targeted units of code.

``--no-coverage``
   Ignores all code coverage reporting configured in the XML configuration file. No coverage data will be collected or reported.


.. _appendixes.cli-options.miscellaneous:

Miscellaneous
=============

``-h``, ``--help``
   Prints the usage information showing all available command-line options and then exits.

``--version``
   Prints the PHPUnit version string and then exits.

``--atleast-version <min>``
   Checks whether the installed PHPUnit version is at least the specified minimum version. Exits with code 0 if the condition is met, or 1 otherwise.

``--check-version``
   Checks whether the installed PHPUnit version is the latest available release. This requires an internet connection to query the latest version information.

``--check-php-configuration``
   Checks whether the current PHP configuration follows best practices for running PHPUnit. Reports any ``php.ini`` settings that may cause issues during test execution.


.. _appendixes.cli-options.phar-only:

PHP Archive (PHAR) Only
=======================

The following options are only available when PHPUnit is used from a :ref:`PHP Archive (PHAR) <installation.phar>`.

``--manifest``
   Prints the Software Bill of Materials (SBOM) for the PHP archive in plain-text format and then exits.

``--sbom``
   Prints the Software Bill of Materials (SBOM) for the PHP archive in CycloneDX XML format and then exits.

``--composer-lock``
   Prints the ``composer.lock`` file that was used to build the PHP archive and then exits.
