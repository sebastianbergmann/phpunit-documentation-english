

.. _appendixes.xml-configuration-file:

**********************
XML Configuration File
**********************

.. _appendixes.xml-configuration-file.phpunit:

The ``<phpunit>`` Element
=========================

.. _appendixes.xml-configuration-file.phpunit.backupGlobals:

The ``backupGlobals`` Attribute
-------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

PHPUnit can optionally backup all global and super-global variables before each test and restore this backup after each test.

This attribute configures this operation for all tests. When it is ``false``, the operation can be enabled for individual test classes and test methods using the ``BackupGlobals`` attribute. When it is ``true``, the operation cannot be disabled using ``BackupGlobals(false)``.

.. admonition:: Deprecation: The ``backupGlobals`` attribute is deprecated

   The ``backupGlobals`` attribute is deprecated and will be removed in PHPUnit 15.
   PHPUnit triggers a PHPUnit deprecation when it is used, whatever its value is.

   See :ref:`fixtures.global-state` for what to use instead.

.. _appendixes.xml-configuration-file.phpunit.backupStaticProperties:

The ``backupStaticProperties`` Attribute
----------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

PHPUnit can optionally backup all static properties in all declared classes before each test and restore this backup after each test.

This attribute configures this operation for all tests. When it is ``false``, the operation can be enabled for individual test classes and test methods using the ``BackupStaticProperties`` attribute. When it is ``true``, the operation cannot be disabled using ``BackupStaticProperties(false)``.

.. admonition:: Deprecation: The ``backupStaticProperties`` attribute is deprecated

   The ``backupStaticProperties`` attribute is deprecated and will be removed in PHPUnit 15.
   PHPUnit triggers a PHPUnit deprecation when it is used, whatever its value is.

   See :ref:`fixtures.global-state` for what to use instead.

.. _appendixes.xml-configuration-file.phpunit.bootstrap:

The ``bootstrap`` Attribute
---------------------------

This attribute configures the bootstrap script that is loaded before the tests are executed. This script usually only registers the autoloader callback that is used to load the code under test.

.. _appendixes.xml-configuration-file.phpunit.cacheDirectory:

The ``cacheDirectory`` Attribute
--------------------------------

This attribute configures the directory in which PHPUnit stores data between test suite runs.
The following data is stored in this directory:

- ``test-run-history``: Status and duration of each test from previous test suite runs (used for reordering tests based on previous defects or duration, for instance; see below)
- ``test-index``: What is known about the tests in each test file without loading it (only written when this is enabled, see :ref:`appendixes.xml-configuration-file.phpunit.cacheTestIndex`; used to not load test files that cannot contribute a test when tests are selected by group or by name)
- ``test-impact-data``: What each test depends on (only written when the recording of test impact data is enabled, see :ref:`appendixes.xml-configuration-file.phpunit.recordTestImpactData`; used to only run the tests that can be affected by what changed, see :ref:`test-impact-analysis`)
- ``code-coverage``: Results of static analysis of tested code and test code (only written when code coverage reporting is requested; significantly improves performance of code coverage analysis on subsequent runs)

The directory is created, together with the directories above it that do not exist yet, when PHPUnit loads the configuration, not when something is written to it for the first time. An invocation that loads the configuration without running tests therefore creates it as well: ``--list-suites``, ``--list-groups``, ``--list-tests``, ``--list-test-files``, and ``--show-effective-configuration`` do, for instance. ``--help``, ``--version``, ``--check-version``, ``--check-php-configuration``, and ``--validate-configuration`` do not.

A cache directory that is configured has to be usable. When the directory cannot be created, or when it exists and PHPUnit cannot write to it, PHPUnit prints an error message that names the directory and does not run tests:

.. code-block:: text

    Cache directory "/path/to/project/.phpunit.cache" cannot be created

.. code-block:: text

    Cache directory "/path/to/project/.phpunit.cache" cannot be written to

The shell exit code is then ``2``. This is checked before the bootstrap script, the test runner extensions, and the tests are loaded, and it does not depend on whether the test run would write something to the directory. Whether PHPUnit can write to the directory is found out by creating a file in it, which is deleted again right away.

The same applies to ``--warm-coverage-cache``. The options that list what a test suite contains, ``--list-suites``, ``--list-groups``, ``--list-tests``, ``--list-tests-xml``, ``--list-test-ids``, and ``--list-test-files``, do not write to the cache directory and work without one that can be used, unless the test index is cached. This is also the case for ``--list-tests-that-depend-on`` and ``--explain-impacted``, which only read the test impact data in it (see :ref:`test-impact-analysis`). ``--show-effective-configuration`` works as well and shows that a test run would not be started (see :ref:`appendixes.configuration.show-effective-configuration`).

A project that is mounted read-only, in a container for instance, therefore cannot be tested with a cache directory inside the project. Use ``--cache-directory`` to configure a directory that can be written to in this case. The directory that is configured using ``--cache-directory`` is used in place of the one that is configured using this attribute, also when it cannot be used: PHPUnit does not fall back to the directory from the XML configuration file.

.. _appendixes.xml-configuration-file.phpunit.cacheTestIndex:

The ``cacheTestIndex`` Attribute
--------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

PHPUnit has to load a test file to find out which tests it contains. A test run that selects a few tests by group or by name therefore loads every test file, and calls every data provider, before it runs the first test.

This attribute configures the caching of what PHPUnit learns about a test file when it loads it: the test class, its test methods, the groups that each test method is in, and whether a test method has data sets. This test index is stored in the ``test-index`` file in the :ref:`cache directory <appendixes.xml-configuration-file.phpunit.cacheDirectory>`. A later test run that selects tests by group or by name does not load a test file when the test index shows that none of the tests in it can be selected:

- Tests are selected by group when ``--group``, ``--exclude-group``, ``--covers``, ``--uses``, or ``--requires-php-extension`` is used, or when the :ref:`\<groups\> <appendixes.xml-configuration-file.groups>` element is configured. The groups of a test do not depend on its data sets, so this can be decided for every test file. The groups that the tests of a test file are added to using the ``groups`` attribute of a ``<directory>`` or ``<file>`` element of a :ref:`\<testsuite\> <appendixes.xml-configuration-file.testsuites.testsuite>` element are taken into account.

- Tests are selected by name when ``--filter`` is used. The name of a data set is part of the name of a test, and it is only known after the data provider was called. A test file that has a test method with data sets is therefore always loaded when tests are selected by name. ``--exclude-filter`` does not keep a test file from being loaded.

A test run that does not select tests by group or by name loads every test file. It still records what it learns, so the first test run with this attribute set to ``true`` is the one that fills the test index.

What is recorded for a test file is only used while the files it was derived from have the contents they had when it was recorded: the test file, the files that declare the parent classes of the test class, the files that declare the traits that these classes use, and the files of the other classes that a test method of the test class uses a data provider of (see :ref:`appendixes.attributes.DataProviderExternal`). A test file for which this is not the case is loaded, and what is recorded for it is replaced. The test index as a whole is discarded when it was written by another version of PHPUnit or by another version of PHP.

The test index does not change which tests are run or what PHPUnit reports about them. The following is always loaded for this reason:

- a test file that PHPUnit triggered a warning for, or had anything else to say about, when it loaded the file, so that this is said again
- a test file that does not declare a test class, or whose test class has no test methods
- a PHPT test

What does change is what happens before the first test is run, and this is visible to a test runner extension, in the output of ``--debug``, and in the event logfiles: the data providers of a test file that is not loaded are not called, so the events for them are not emitted, and the number of tests that the ``PHPUnit\Event\TestSuite\Loaded`` event reports is the number of tests in the test files that were loaded.

``--list-suites`` does not use the test index, because it reports the number of tests of each test suite regardless of how tests are selected.

The test index requires a cache directory. PHPUnit emits the test runner warning ``Cannot cache the test index because no cache directory is configured`` and loads every test file when this attribute is set to ``true`` and no cache directory is configured.

Use ``--cache-test-index`` on the command line to enable, and ``--do-not-cache-test-index`` to disable, the caching of the test index for a single invocation.

.. _appendixes.xml-configuration-file.phpunit.recordTestRunHistory:

The ``recordTestRunHistory`` Attribute
--------------------------------------

Possible values: ``true`` or ``false`` (default: ``true``)

This attribute configures the recording of the status and duration of each test in the ``test-run-history`` file. This is required for ordering tests by defects or duration with the ``executionOrder`` attribute (see :ref:`appendixes.xml-configuration-file.phpunit.executionOrder`). PHPUnit also uses it to estimate how long running the tests will take (see :ref:`textui.output.runtime.estimate`).

The file is an SQLite database to which each test run adds its results. The results of the last 100 test runs are kept. Older results are deleted from time to time, unless they are the last that is known about a test. A file that PHPUnit cannot use, for instance because it is damaged or was written by a version of PHPUnit that uses another format, is replaced, and the test run history starts anew. The structure of the database is an implementation detail of PHPUnit and can change at any time.

Use ``--do-not-record-test-run-history`` on the command line or set this attribute to ``false`` to prevent the writing of the ``test-run-history`` file.

PHPUnit emits a test runner warning such as ``Tests cannot be ordered by defects because recording of the test run history is disabled`` when ordering by defects or duration is configured while the recording of the test run history is disabled.

.. _appendixes.xml-configuration-file.phpunit.recordTestImpactData:

The ``recordTestImpactData`` Attribute
--------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures the recording of what each test depends on in the ``test-impact-data`` file in the :ref:`cache directory <appendixes.xml-configuration-file.phpunit.cacheDirectory>`. This is what PHPUnit uses to run only the tests that can be affected by a change (see :ref:`test-impact-analysis`).

Recording requires a cache directory, a :ref:`\<source\> <appendixes.xml-configuration-file.source>` element, and a code coverage driver. PHPUnit emits a test runner warning when test impact data cannot be recorded (see :ref:`test-impact-analysis.recording.not-possible`).

Use ``--do-not-record-test-impact-data`` on the command line or set this attribute to ``false`` to prevent the writing of the ``test-impact-data`` file.

.. _appendixes.xml-configuration-file.phpunit.deriveTestImpactDataFromCoverageTargets:

The ``deriveTestImpactDataFromCoverageTargets`` Attribute
---------------------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the test impact data is derived from the code coverage targets that the tests declare, instead of from what the tests execute (see :ref:`test-impact-analysis.coverage-targets`). Setting this attribute to ``true`` also enables the recording of test impact data.

PHPUnit emits a test runner warning and does not derive test impact data when code coverage metadata is not required for all tests (see :ref:`appendixes.xml-configuration-file.phpunit.requireCoverageMetadata`).

.. _appendixes.xml-configuration-file.phpunit.colors:

The ``colors`` Attribute
------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether colors are used in PHPUnit's output.

Setting this attribute to ``true`` is equivalent to using the ``--colors=always`` CLI option: colors are used unconditionally, even when the output is not written to a terminal that supports them.

Setting this attribute to ``false`` is equivalent to using the ``--colors=never`` CLI option.

The XML configuration file has no equivalent for ``--colors=auto``, which uses colors only when the terminal supports them. The ``--colors`` CLI option takes precedence over this attribute.

Before PHPUnit 12.5.17, setting this attribute to ``true`` was equivalent to using the ``--colors=auto`` CLI option.

.. _appendixes.xml-configuration-file.phpunit.columns:

The ``columns`` Attribute
-------------------------

Possible values: integer or string ``max`` (default: ``80``)

This attribute configures the number of columns to use for progress output.

If ``max`` is defined as value, the number of columns will be maximum of the current terminal.

.. _appendixes.xml-configuration-file.phpunit.controlGarbageCollector:

The ``controlGarbageCollector`` Attribute
-----------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

When the PHP runtime automatically performs `garbage collection <https://www.php.net/manual/en/features.gc.php>`_
then this may happen in the middle of the preparation (fixture setup) of a test or in the middle of the execution of a test.
This can have a negative impact on test execution performance.

Configuring ``controlGarbageCollector="true"`` has the following effects:

* Deactivate automatic garbage collection using ``gc_disable()`` before the first test is run
* Trigger garbage collection using ``gc_collect_cycles()`` before the first test is run
* Trigger garbage collection using ``gc_collect_cycles()`` after each n-th test
* Trigger garbage collection after using ``gc_collect_cycles()`` after the last test was run
* Activate automatic garbage collection using ``gc_enable()`` after the last test was run

The number of tests to execute before garbage collection is triggered is controlled by
``numberOfTestsBeforeGarbageCollection`` (see below).

.. _appendixes.xml-configuration-file.phpunit.numberOfTestsBeforeGarbageCollection:

The ``numberOfTestsBeforeGarbageCollection`` Attribute
------------------------------------------------------

Possible values: integer (default: ``100``)

Configures the number of tests to execute before garbage collection is triggered (see above).

.. _appendixes.xml-configuration-file.phpunit.numberOfTestClassesBeforeWorkerRecycling:

The ``numberOfTestClassesBeforeWorkerRecycling`` Attribute
----------------------------------------------------------

Possible values: non-negative integer (default: ``0``)

This attribute configures the number of test classes that a worker process of a parallel test run runs before it is replaced with a new process. The default value ``0`` means that a worker process is never replaced. See :ref:`parallel-test-execution.workers.recycling`.

This attribute has no effect unless tests are run in parallel, which is requested using the ``--parallel`` CLI option.

This configuration can be overridden for a single run using the ``--recycle-workers-after`` CLI option.

.. _appendixes.xml-configuration-file.phpunit.requireCoverageMetadata:

The ``requireCoverageMetadata`` Attribute
-----------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether a test will be marked as risky (see :ref:`risky-tests.unintentionally-covered-code`) when it does not indicate the code it intends to cover using an attribute.

For tests that are attributed with ``Small``, ``Medium``, or ``Large``, this attribute can be overridden using ``requireCoverageMetadataOnSmallTests``, ``requireCoverageMetadataOnMediumTests``, and ``requireCoverageMetadataOnLargeTests`` (see below).

.. _appendixes.xml-configuration-file.phpunit.requireCoverageMetadataOnSmallTests:

The ``requireCoverageMetadataOnSmallTests`` Attribute
-----------------------------------------------------

Possible values: ``true`` or ``false`` (default: the value of ``requireCoverageMetadata``)

This attribute configures whether a test that is attributed with ``Small`` will be marked as risky (see :ref:`risky-tests.unintentionally-covered-code`) when it does not indicate the code it intends to cover using an attribute.

This attribute has precedence over ``requireCoverageMetadata`` (see above) for tests that are attributed with ``Small``.

.. _appendixes.xml-configuration-file.phpunit.requireCoverageMetadataOnMediumTests:

The ``requireCoverageMetadataOnMediumTests`` Attribute
------------------------------------------------------

Possible values: ``true`` or ``false`` (default: the value of ``requireCoverageMetadata``)

This attribute configures whether a test that is attributed with ``Medium`` will be marked as risky (see :ref:`risky-tests.unintentionally-covered-code`) when it does not indicate the code it intends to cover using an attribute.

This attribute has precedence over ``requireCoverageMetadata`` (see above) for tests that are attributed with ``Medium``.

.. _appendixes.xml-configuration-file.phpunit.requireCoverageMetadataOnLargeTests:

The ``requireCoverageMetadataOnLargeTests`` Attribute
-----------------------------------------------------

Possible values: ``true`` or ``false`` (default: the value of ``requireCoverageMetadata``)

This attribute configures whether a test that is attributed with ``Large`` will be marked as risky (see :ref:`risky-tests.unintentionally-covered-code`) when it does not indicate the code it intends to cover using an attribute.

This attribute has precedence over ``requireCoverageMetadata`` (see above) for tests that are attributed with ``Large``.

.. _appendixes.xml-configuration-file.phpunit.requireSealedMockObjects:

The ``requireSealedMockObjects`` Attribute
------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether a test will be marked as risky (see :ref:`risky-tests.unintentionally-covered-code`) when it does not seal the mock objects it creates (see :ref:`test-doubles.mock-objects.requiring-sealed-mock-objects`).

.. _appendixes.xml-configuration-file.phpunit.processIsolation:

The ``processIsolation`` Attribute
----------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether each test should be run in a separate PHP process for increased isolation.

.. _appendixes.xml-configuration-file.phpunit.stopOnDefect:

The ``stopOnDefect`` Attribute
------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the test suite execution should be stopped after the first error, failure, warning, or risky test.

.. _appendixes.xml-configuration-file.phpunit.stopOnError:

The ``stopOnError`` Attribute
-----------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the test suite execution should be stopped after the first error.

.. _appendixes.xml-configuration-file.phpunit.stopOnFailure:

The ``stopOnFailure`` Attribute
-------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the test suite execution should be stopped after the first failure.

.. _appendixes.xml-configuration-file.phpunit.stopOnWarning:

The ``stopOnWarning`` Attribute
-------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the test suite execution should be stopped after the first test warning.

.. _appendixes.xml-configuration-file.phpunit.stopOnRisky:

The ``stopOnRisky`` Attribute
-----------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the test suite execution should be stopped after the first risky test.

.. _appendixes.xml-configuration-file.phpunit.stopOnDeprecation:

The ``stopOnDeprecation`` Attribute
-----------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the test suite execution should be stopped after first test
that triggered a deprecation (``E_DEPRECATED``, ``E_USER_DEPRECATED``, or PHPUnit deprecation).

.. _appendixes.xml-configuration-file.phpunit.stopOnNotice:

The ``stopOnNotice`` Attribute
------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the test suite execution should be stopped after first test
that triggered a notice (``E_STRICT``, ``E_NOTICE``, or ``E_USER_NOTICE``).

.. _appendixes.xml-configuration-file.phpunit.stopOnSkipped:

The ``stopOnSkipped`` Attribute
-------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the test suite execution should be stopped after first skipped test.

.. _appendixes.xml-configuration-file.phpunit.stopOnIncomplete:

The ``stopOnIncomplete`` Attribute
----------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the test suite execution should be stopped after first incomplete test.

.. _appendixes.xml-configuration-file.phpunit.failOnAllIssues:

The ``failOnAllIssues`` Attribute
---------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the PHPUnit test runner should exit with a shell exit code that indicates failure when an issue is triggered.

Configuring ``failOnAllIssues="true"`` is equivalent to configuring
``failOnDeprecation="true"``, ``failOnEmptyTestSuite="true"``,
``failOnIncomplete="true"``, ``failOnNotice="true"``,
``failOnPhpunitDeprecation="true"``, ``failOnPhpunitNotice="true"``,
``failOnPhpunitWarning="true"``, ``failOnRisky="true"``,
``failOnSkipped="true"``, and ``failOnWarning="true"``.

.. admonition:: Precedence over fine-grained ``failOn*`` settings

   ``failOnAllIssues="true"`` takes precedence over the fine-grained
   ``failOn*`` attributes documented below. When ``failOnAllIssues`` is
   configured to ``true``, configuring a fine-grained ``failOn*`` attribute
   to ``false`` has no effect. For example, configuring
   ``failOnAllIssues="true"`` together with ``failOnDeprecation="false"``
   does not disable failing on deprecations.

   The ``--do-not-fail-on-*`` CLI options are the only way to not fail on
   a specific issue type when ``failOnAllIssues="true"`` is configured.

   So that this conflict does not go unnoticed, PHPUnit emits a test runner
   warning when a fine-grained ``failOn*`` attribute is explicitly configured
   to ``false`` while ``failOnAllIssues`` is enabled, for example
   ``failOnDeprecation="false" has no effect because failOnAllIssues is
   enabled. Use the --do-not-fail-on-deprecation CLI option instead``.

.. admonition:: Backward Compatibility

   Please note that if you configure ``failOnAllIssues`` to ``true``
   then you opt in to failing on additional issues in later versions of PHPUnit
   that will be put under the control of this setting. This is not considered
   to be a break of backward compatibility and rather the expected behaviour
   of this setting.

.. _appendixes.xml-configuration-file.phpunit.failOnEmptyTestSuite:

The ``failOnEmptyTestSuite`` Attribute
--------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the PHPUnit test runner should exit with a shell exit code that indicates failure when the configured test suite is empty.

.. _appendixes.xml-configuration-file.phpunit.failOnWarning:

The ``failOnWarning`` Attribute
-------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the PHPUnit test runner should exit with a shell exit code that indicates failure when all tests are successful but there are tests that had warnings.

.. _appendixes.xml-configuration-file.phpunit.failOnRisky:

The ``failOnRisky`` Attribute
-----------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the PHPUnit test runner should exit with a shell exit code that indicates failure when all tests are successful but there are tests that were marked as risky.

.. _appendixes.xml-configuration-file.phpunit.failOnDeprecation:

The ``failOnDeprecation`` Attribute
-----------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the PHPUnit test runner should exit with a shell exit code that indicates failure when all tests are successful but there are tests that triggered a deprecation (``E_DEPRECATED`` or ``E_USER_DEPRECATED``).

.. _appendixes.xml-configuration-file.phpunit.failOnSelfDeprecation:

The ``failOnSelfDeprecation`` Attribute
---------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the PHPUnit test runner should exit with a shell exit code that indicates failure when all tests are successful but there are tests that triggered a deprecation (``E_DEPRECATED`` or ``E_USER_DEPRECATED``) by first-party code in first-party code.

This setting only takes effect when PHPUnit can identify how a deprecation was triggered, which requires the ``<source>`` element (see :ref:`appendixes.xml-configuration-file.source`) to be configured. See :ref:`error-handling.failing-on-deprecations-by-trigger` for details.

.. _appendixes.xml-configuration-file.phpunit.failOnDirectDeprecation:

The ``failOnDirectDeprecation`` Attribute
-----------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the PHPUnit test runner should exit with a shell exit code that indicates failure when all tests are successful but there are tests that triggered a deprecation (``E_DEPRECATED`` or ``E_USER_DEPRECATED``) by first-party code in third-party code.

This setting only takes effect when PHPUnit can identify how a deprecation was triggered, which requires the ``<source>`` element (see :ref:`appendixes.xml-configuration-file.source`) to be configured. See :ref:`error-handling.failing-on-deprecations-by-trigger` for details.

.. _appendixes.xml-configuration-file.phpunit.failOnIndirectDeprecation:

The ``failOnIndirectDeprecation`` Attribute
-------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the PHPUnit test runner should exit with a shell exit code that indicates failure when all tests are successful but there are tests that triggered a deprecation (``E_DEPRECATED`` or ``E_USER_DEPRECATED``) by third-party code.

This setting only takes effect when PHPUnit can identify how a deprecation was triggered, which requires the ``<source>`` element (see :ref:`appendixes.xml-configuration-file.source`) to be configured. See :ref:`error-handling.failing-on-deprecations-by-trigger` for details.

.. _appendixes.xml-configuration-file.phpunit.failOnPhpunitDeprecation:

The ``failOnPhpunitDeprecation`` Attribute
------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the PHPUnit test runner should exit with a shell exit code that indicates failure when all tests are successful but PHPUnit deprecations were triggered.

.. _appendixes.xml-configuration-file.phpunit.failOnPhpunitNotice:

The ``failOnPhpunitNotice`` Attribute
------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the PHPUnit test runner should exit with a shell exit code that indicates failure when all tests are successful but PHPUnit notices were triggered.

.. _appendixes.xml-configuration-file.phpunit.failOnPhpunitWarning:

The ``failOnPhpunitWarning`` Attribute
------------------------------------------

Possible values: ``true`` or ``false`` (default: ``true``)

This attribute configures whether the PHPUnit test runner should exit with a shell exit code that indicates failure when all tests are successful but PHPUnit warnings were triggered.

.. _appendixes.xml-configuration-file.phpunit.failOnNotice:

The ``failOnNotice`` Attribute
------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the PHPUnit test runner should exit with a shell exit code that indicates failure when all tests are successful but there are tests that triggered a notice (``E_STRICT``, ``E_NOTICE``, or ``E_USER_NOTICE``).

.. _appendixes.xml-configuration-file.phpunit.failOnSkipped:

The ``failOnSkipped`` Attribute
-------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the PHPUnit test runner should exit with a shell exit code that indicates failure when all tests are successful but there are tests that were marked as skipped.

.. _appendixes.xml-configuration-file.phpunit.failOnIncomplete:

The ``failOnIncomplete`` Attribute
----------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the PHPUnit test runner should exit with a shell exit code that indicates failure when all tests are successful but there are tests that were marked as incomplete.

.. _appendixes.xml-configuration-file.phpunit.beStrictAboutChangesToGlobalState:

The ``beStrictAboutChangesToGlobalState`` Attribute
---------------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether PHPUnit should mark a test as risky when global state is manipulated by the code under test (or the test code).

.. admonition:: Deprecation: The ``beStrictAboutChangesToGlobalState`` attribute is deprecated

   The ``beStrictAboutChangesToGlobalState`` attribute is deprecated and will be removed in PHPUnit 15.
   PHPUnit triggers a PHPUnit deprecation when it is used, whatever its value is.

   See :ref:`fixtures.global-state` for what to use instead.

.. _appendixes.xml-configuration-file.phpunit.beStrictAboutOutputDuringTests:

The ``beStrictAboutOutputDuringTests`` Attribute
------------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether PHPUnit should mark a test as risky when the code under test (or the test code) prints output.

.. _appendixes.xml-configuration-file.phpunit.beStrictAboutTestsThatDoNotTestAnything:

The ``beStrictAboutTestsThatDoNotTestAnything`` Attribute
---------------------------------------------------------

Possible values: ``true`` or ``false`` (default: ``true``)

This attribute configures whether PHPUnit should mark a test as risky when no assertions are performed (expectations are also considered).

.. _appendixes.xml-configuration-file.phpunit.beStrictAboutCoverageMetadata:

The ``beStrictAboutCoverageMetadata`` Attribute
-----------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether PHPUnit should mark a test as risky when it executes code that is not specified to be covered or used using an attribute.

.. _appendixes.xml-configuration-file.phpunit.requireCoverageContribution:

The ``requireCoverageContribution`` Attribute
---------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether PHPUnit should mark a test as risky when it has code coverage targets but does not execute any line of the targeted code.

.. _appendixes.xml-configuration-file.phpunit.enforceTimeLimit:

The ``enforceTimeLimit`` Attribute
----------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether time limits should be enforced.

.. _appendixes.xml-configuration-file.phpunit.defaultTimeLimit:

The ``defaultTimeLimit`` Attribute
----------------------------------

Possible values: integer (default: ``1``)

This attribute configures the default time limit (in seconds).

.. _appendixes.xml-configuration-file.phpunit.diffContext:

The ``diffContext`` Attribute
-----------------------------

Possible values: integer (default: ``3``)

This attribute configures the number of context lines shown around changes in diffs.

.. _appendixes.xml-configuration-file.phpunit.timeoutForSmallTests:

The ``timeoutForSmallTests`` Attribute
--------------------------------------

Possible values: integer (default: ``1``)

This attribute configures the time limit for tests attributed with ``Small`` (in seconds).

.. _appendixes.xml-configuration-file.phpunit.timeoutForMediumTests:

The ``timeoutForMediumTests`` Attribute
---------------------------------------

Possible values: integer (default: ``10``)

This attribute configures the time limit for tests attributed with ``Medium`` (in seconds).

.. _appendixes.xml-configuration-file.phpunit.timeoutForLargeTests:

The ``timeoutForLargeTests`` Attribute
--------------------------------------

Possible values: integer (default: ``60``)

This attribute configures the time limit for tests attributed with ``Large`` (in seconds).

.. _appendixes.xml-configuration-file.phpunit.defaultTestSuite:

The ``defaultTestSuite`` Attribute
----------------------------------

This attribute configures the name of the default test suite.

.. _appendixes.xml-configuration-file.phpunit.stderr:

The ``stderr`` Attribute
------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether PHPUnit should print its output to ``stderr`` instead of ``stdout``.

.. _appendixes.xml-configuration-file.phpunit.reverseDefectList:

The ``reverseDefectList`` Attribute
-----------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether tests that are not successful should be printed in reverse order.

.. _appendixes.xml-configuration-file.phpunit.executionOrder:

The ``executionOrder`` Attribute
--------------------------------

Possible values: ``default``, ``defects``, ``duration-ascending``, ``duration-descending``, ``modified-ascending``, ``modified-descending``, ``random``, ``reverse``, ``size-ascending``, ``size-descending`` (default: ``default``)

This attribute configures the order in which tests are executed. It configures a pipeline of reordering stages that is applied to the tests of every test suite, one stage after another (see :ref:`textui.test-execution-order`). The stages are applied in the order in which the values that configure them are written.

An order is a stage that sorts the tests of a test suite. Exactly one order can be configured:

- ``default``: ordered in the order in which PHPUnit found the tests (does not use the test run history)
- ``duration-ascending``: ordered by duration (fastest test first, slowest test last), requires enabled :ref:`test run history<appendixes.xml-configuration-file.phpunit.recordTestRunHistory>`
- ``duration-descending``: ordered by duration (slowest test first, fastest test last), requires enabled :ref:`test run history<appendixes.xml-configuration-file.phpunit.recordTestRunHistory>`
- ``modified-ascending``: ordered by the time the source files of a test were last modified (least recently modified test first)
- ``modified-descending``: ordered by the time the source files of a test were last modified (most recently modified test first)
- ``random``: ordered randomly
- ``reverse``: ordered as PHPUnit found the tests, then ordered in reverse
- ``size-ascending``: ordered by size (small, medium, large, unknown), also see :ref:`appendixes.attributes.Small`, :ref:`appendixes.attributes.Medium`, and :ref:`appendixes.attributes.Large`
- ``size-descending``: ordered by size in reverse (large, medium, small, unknown)

The order may be followed by ``,defects``, for instance ``executionOrder="duration-ascending,defects"``. This adds a second stage that moves the tests that errored or failed during the previous test run to the front. Tests that are not moved to the front keep the order that the first stage established. This requires enabled :ref:`test run history<appendixes.xml-configuration-file.phpunit.recordTestRunHistory>`. ``executionOrder="defects"`` can also be used on its own, without configuring an order. Because the stages are applied in the order in which they are written, ``defects`` has to be written after the order: with ``executionOrder="defects,duration-ascending"``, the defective tests do not stay at the front.

``default`` resets what the values written before it configured, including ``defects``, so ``executionOrder="random,default,reverse"`` configures one order: ``reverse``.

The XML configuration file cannot be loaded when this attribute configures more than one order, for instance ``duration-ascending,reverse``, uses a value more than once, or uses a value that PHPUnit does not know.

Ordering by modification time is intended for local development and is not meaningful on a continuous integration server, where all files are usually written at the same time (see :ref:`textui.test-execution-order`).

Whether dependencies between tests are resolved is configured using the :ref:`resolveDependencies<appendixes.xml-configuration-file.phpunit.resolveDependencies>` attribute. Dependency resolution is always the last stage of the pipeline. It does not depend on the value of this attribute.

.. _appendixes.xml-configuration-file.phpunit.resolveDependencies:

The ``resolveDependencies`` Attribute
-------------------------------------

Possible values: ``true`` or ``false`` (default: ``true``)

This attribute configures whether dependencies between tests (expressed using the ``Depends*`` attributes) should be resolved. When they are, the tests of each test suite are reordered so that as many dependencies as possible are satisfied. This reordering is always applied last, after the reordering configured using the :ref:`executionOrder<appendixes.xml-configuration-file.phpunit.executionOrder>` attribute. The value of the ``executionOrder`` attribute has no effect on whether dependencies are resolved.

.. _appendixes.xml-configuration-file.phpunit.testdox:

The ``testdox`` Attribute
-------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the output should be printed in TestDox format.

.. _appendixes.xml-configuration-file.phpunit.testdoxSummary:

The ``testdoxSummary`` Attribute
--------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether TestDox output for non-successful tests should be repeated after the regular TestDox output.

.. _appendixes.xml-configuration-file.phpunit.displayDetailsOnAllIssues:

The ``displayDetailsOnAllIssues`` Attribute
-------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether details on all issues should be printed.

.. admonition:: Backward Compatibility

   Please note that if you configure ``displayDetailsOnAllIssues`` to ``true``
   then you opt in to printing additional issues in later versions of PHPUnit
   that will be put under the control of this setting. This is not considered
   to be a break of backward compatibility and rather the expected behaviour
   of this setting.

.. _appendixes.xml-configuration-file.phpunit.displayDetailsOnIncompleteTests:

The ``displayDetailsOnIncompleteTests`` Attribute
-------------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether details on incomplete tests should be printed.

.. _appendixes.xml-configuration-file.phpunit.displayDetailsOnSkippedTests:

The ``displayDetailsOnSkippedTests`` Attribute
----------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether details on skipped tests should be printed.

.. _appendixes.xml-configuration-file.phpunit.displayDetailsOnTestsThatTriggerDeprecations:

The ``displayDetailsOnTestsThatTriggerDeprecations`` Attribute
--------------------------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether details on tests that triggered deprecations should be printed.

.. _appendixes.xml-configuration-file.phpunit.displayDetailsOnPhpunitDeprecations:

The ``displayDetailsOnPhpunitDeprecations`` Attribute
-----------------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether details on PHPUnit deprecations should be printed.

.. _appendixes.xml-configuration-file.phpunit.displayDetailsOnPhpunitNotices:

The ``displayDetailsOnPhpunitNotices`` Attribute
-----------------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether details on PHPUnit notices should be printed.

.. _appendixes.xml-configuration-file.phpunit.displayDetailsOnTestsThatTriggerErrors:

The ``displayDetailsOnTestsThatTriggerErrors`` Attribute
--------------------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether details on tests that triggered errors should be printed.

.. _appendixes.xml-configuration-file.phpunit.displayDetailsOnTestsThatTriggerNotices:

The ``displayDetailsOnTestsThatTriggerNotices`` Attribute
---------------------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether details on tests that triggered notices should be printed.

.. _appendixes.xml-configuration-file.phpunit.displayDetailsOnTestsThatTriggerWarnings:

The ``displayDetailsOnTestsThatTriggerWarnings`` Attribute
----------------------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether details on tests that triggered warnings should be printed.

.. _appendixes.xml-configuration-file.phpunit.triggeringTestsLimit:

The ``triggeringTestsLimit`` Attribute
--------------------------------------

Possible values: integer (default: ``0``)

This attribute configures the maximum number of entries that are listed for the tests that triggered an issue when details on deprecations, notices, warnings, or errors triggered by tests are printed. The tests are grouped by test method and, if needed, by test class before the limit is applied (see :ref:`error-handling.triggering-tests-limit`).

When set to ``0`` (default) then all tests that triggered an issue are listed individually. A value that is not a non-negative integer has the same effect.

.. _appendixes.xml-configuration-file.phpunit.displayPropertyStatistics:

The ``displayPropertyStatistics`` Attribute
-------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether statistics of the examples of :ref:`properties <property-based-testing>` are displayed after the tests were run: how many examples each property was checked with, how many examples were rejected, how the examples were classified, and which values were observed (see :ref:`property-based-testing.knowing-what-was-tested`).

This configuration can be enabled for a single run using the ``--display-property-statistics`` CLI option.

.. _appendixes.xml-configuration-file.phpunit.shortenArraysForExportThreshold:

The ``shortenArraysForExportThreshold`` Attribute
-------------------------------------------------

Possible values: integer (default: ``10``)

This attribute configures whether the export of arrays should be limited to a specified number of elements.

When set to ``0`` then the export of arrays is not limited.

.. _appendixes.xml-configuration-file.phpunit.warnWhenPhpIsNotConfiguredForDevelopment:

The ``warnWhenPhpIsNotConfiguredForDevelopment`` Attribute
----------------------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether the test runner triggers a warning when PHP is not configured for development (see :ref:`installation.configuring-php-for-development`).

When this attribute is set to ``true``, a test runner warning is triggered for each PHP configuration setting that is not configured as recommended.

This configuration can be overridden for a single run using the ``--warn-when-php-is-not-configured-for-development`` and ``--do-not-warn-when-php-is-not-configured-for-development`` CLI options.

.. _appendixes.xml-configuration-file.testsuites:

The ``<testsuites>`` Element
============================

Parent element: ``<phpunit>``

This element is the root for one or more ``<testsuite>`` elements that are used to configure the tests that are to be executed.

.. _appendixes.xml-configuration-file.testsuites.testsuite:

The ``<testsuite>`` Element
---------------------------

Parent element: ``<testsuites>``

A ``<testsuite>`` element must have a ``name`` attribute and may have one or more ``<directory>`` and/or ``<file>`` child elements that configure directories and/or files, respectively, that should be searched for tests. Files and directories can be excluded by using ``<exclude>`` child elements.

.. code-block:: xml

    <phpunit bootstrap="vendor/autoload.php">
      <testsuites>
        <testsuite name="unit">
          <directory>tests/unit</directory>
        </testsuite>

        <testsuite name="integration" bootstrap="tests/integration/bootstrap.php">
          <directory>tests/integration</directory>
        </testsuite>

        <testsuite name="smoke">
          <file>tests/smoke/FirstTest.php</file>
          <file>tests/smoke/SecondTest.php</file>
        </testsuite>
      </testsuites>
    </phpunit>

While the ``<directory>`` element adds all test classes found in a directory to the test suite, the ``<file>`` element adds the test class found in a single file. This is useful when only a few selected files from a directory should be part of a test suite.

The ``bootstrap`` Attribute
***************************

Possible values: string

The ``bootstrap`` attribute can be used to configure an additional bootstrap script for a test suite.

With the configuration shown above:

Invoking the PHPUnit test runner with ``phpunit`` loads ``vendor/autoload.php`` and ``tests/integration/bootstrap.php``.

Invoking the PHPUnit test runner with ``phpunit --testsuite unit`` loads only ``vendor/autoload.php``.

Invoking the PHPUnit test runner with ``phpunit --testsuite integration`` loads ``vendor/autoload.php`` and ``tests/integration/bootstrap.php``.

When a default test suite is configured using the :ref:`defaultTestSuite <appendixes.xml-configuration-file.phpunit.defaultTestSuite>` attribute, invoking the PHPUnit test runner with ``phpunit`` loads only the additional bootstrap script of that test suite. Invoking the PHPUnit test runner with ``phpunit --all`` loads the additional bootstrap scripts of all test suites.

The script configured using the ``bootstrap`` attribute on the ``<phpunit>`` element is always loaded.
Each bootstrap script, even if configured multiple times, is only loaded once.

The ``phpVersion`` and ``phpVersionOperator`` Attributes
********************************************************

Possible values: string

A required PHP version can be specified using the ``phpVersion`` and ``phpVersionOperator`` attributes:

.. code-block:: xml

    <testsuites>
      <testsuite name="unit">
        <directory phpVersion="8.0.0" phpVersionOperator=">=">tests/unit</directory>
      </testsuite>
    </testsuites>

In the example above, the tests from the ``tests/unit`` directory are only added to the test suite if the PHP version is at least 8.0.0. The ``phpVersionOperator`` attribute is optional and defaults to ``>=``.

The ``groups`` Attribute
************************

Possible values: string

The tests that are found using ``<directory>`` and ``<file>`` elements can be added to a comma-separated list of groups:

.. code-block:: xml

    <testsuites>
      <testsuite name="unit">
        <directory groups="foo,bar">tests/foo-bar</directory>
      </testsuite>
    </testsuites>

The group names given here are subject to the same restriction as the group names given with the ``Group`` attribute: a name that contains ``+`` between two other characters cannot be used to select tests, and PHPUnit warns about it (see :ref:`textui.selecting-tests.group`).

.. _appendixes.xml-configuration-file.source:

The ``<source>`` Element
========================

Parent element: ``<phpunit>``

Configures the project's source code files. This is used to restrict code coverage analysis and reporting of deprecations, notices, and warnings to your own code, for instance, while excluding code from third-party dependencies.

In the following, we refer to code that is configured using this element as "your code" or "first-party code". We refer to code that is not "your code" as "third-party code".


.. _appendixes.xml-configuration-file.source.include:

The ``<include>`` Element
-------------------------

Parent element: ``<source>``

Configures a set of files to be included in the list of the project's source code files.

.. code-block:: xml

    <include>
        <directory suffix=".php">src</directory>
    </include>

The example shown above instructs PHPUnit to include all source code files with ``.php`` suffix in the ``src`` directory and its sub-directories.


.. _appendixes.xml-configuration-file.source.exclude:

The ``<exclude>`` Element
-------------------------

Parent element: ``<source>``

Configures a set of files to be excluded from the list of the project's source code files.

.. code-block:: xml

    <include>
        <directory suffix=".php">src</directory>
    </include>

    <exclude>
        <directory suffix=".php">src/generated</directory>
        <file>src/autoload.php</file>
    </exclude>

The example shown above instructs PHPUnit to include all source code files with ``.php`` suffix in the ``src`` directory and its sub-directories, but to exclude all files with ``.php`` suffix in the ``src/generated`` directory and its sub-directories as well as the ``src/autoload.php`` file.


.. _appendixes.xml-configuration-file.source.directory:

The ``<directory>`` Element
---------------------------

Parent elements: ``<include>``, ``<exclude>``

Configures a directory and its sub-directories for inclusion in or exclusion from the list of the project's source code files.

The ``prefix`` Attribute
************************

Possible values: string

Configures a prefix-based filter that is applied to the names of files in the directory and its sub-directories.

The ``suffix`` Attribute
************************

Possible values: string (default: ``'.php'``)

Configures a suffix-based filter that is applied to the names of files in the directory and its sub-directories.

The ``includeInCodeCoverage`` Attribute
***************************************

Possible values: ``true`` or ``false`` (default: ``true``)

Only meaningful when the ``<directory>`` element is a child of ``<include>``.

When set to ``false``, the files in the directory and its sub-directories are part of the project's source code files (for example, for the purpose of reporting deprecations triggered in them) but are not considered for code coverage analysis.


.. _appendixes.xml-configuration-file.source.file:

The ``<file>`` Element
----------------------

Parent elements: ``<include>``, ``<exclude>``

Configures a file for inclusion in or exclusion from the list of the project's source code files.

The ``includeInCodeCoverage`` Attribute
***************************************

Possible values: ``true`` or ``false`` (default: ``true``)

Only meaningful when the ``<file>`` element is a child of ``<include>``.

When set to ``false``, the file is part of the project's source code files (for example, for the purpose of reporting deprecations triggered in it) but is not considered for code coverage analysis.


.. _appendixes.xml-configuration-file.source.deprecationTrigger:

The ``<deprecationTrigger>`` Element
------------------------------------

Parent element: ``<source>``

Some libraries use a wrapper around PHP's ``trigger_error()`` function such as ``symfony/deprecation-contracts``
or ``doctrine/deprecations``. Using such a wrapper adds an additional stack frame that needs to be considered
when reporting of the location where a deprecation was triggered.

The ``<deprecationTrigger>`` element, together with its child elements ``<function>`` and ``<method>``
can be used to configure functions or methods, respectively, as deprecation triggers.

The ``ignoreUndefinedTriggers`` Attribute
*****************************************

Possible values: ``true`` or ``false`` (default: ``false``)

When set to ``true``, functions and methods configured as deprecation triggers that are not defined at the time the configuration is loaded are silently ignored instead of causing a test runner warning.

This is useful, for instance, when a deprecation trigger is provided by a library that is only installed as a development dependency in some projects.

.. _appendixes.xml-configuration-file.source.deprecationTrigger.function:

The ``<function>`` Element
**************************

Parent element: ``<deprecationTrigger>``

.. code-block:: xml

    <deprecationTrigger>
         <function>trigger_deprecation</function>
     </deprecationTrigger>

The example configuration shown above configures the global function ``trigger_deprecation()`` as a deprecation trigger.

.. _appendixes.xml-configuration-file.source.deprecationTrigger.method:

The ``<method>`` Element
************************

Parent element: ``<deprecationTrigger>``

.. code-block:: xml

    <deprecationTrigger>
         <method>DeprecationTrigger::triggerDeprecation</method>
     </deprecationTrigger>

The example configuration shown above configures the ``public`` ``static`` method ``triggerDeprecation()``
of the ``DeprecationTrigger`` class as a deprecation trigger.

.. _appendixes.xml-configuration-file.source.issueTriggerResolvers:

The ``<issueTriggerResolvers>`` Element
---------------------------------------

Parent element: ``<source>``

The ``<issueTriggerResolvers>`` element can be used to register custom issue trigger resolver classes.
An issue trigger resolver allows you to override how PHPUnit determines the caller and callee files
when classifying issues (deprecations, notices, warnings) as ``self``, ``direct``, ``indirect``, or ``test``.

This is useful when a framework or library wraps ``trigger_error()`` in a way that the
``<deprecationTrigger>`` element cannot handle, for instance when the wrapper is a method that requires
inspecting the error message or the stack trace arguments to determine the correct caller and callee.

.. _appendixes.xml-configuration-file.source.issueTriggerResolvers.issueTriggerResolver:

The ``<issueTriggerResolver>`` Element
**************************************

Parent element: ``<issueTriggerResolvers>``

.. code-block:: xml

    <issueTriggerResolvers>
        <issueTriggerResolver className="Vendor\FrameworkResolver"/>
    </issueTriggerResolvers>

The ``className`` attribute must be the fully qualified class name of a class that implements the
``PHPUnit\Runner\IssueTriggerResolver\Resolver`` interface.

Multiple resolvers can be registered:

.. code-block:: xml

    <issueTriggerResolvers>
        <issueTriggerResolver className="Vendor\FirstResolver"/>
        <issueTriggerResolver className="Vendor\SecondResolver"/>
    </issueTriggerResolvers>

Resolvers are called in the order they are listed. Each resolver can either return a
``PHPUnit\Runner\IssueTriggerResolver\Resolution`` object (to override the caller/callee determination)
or return ``null`` to defer to the next resolver in the chain. If no custom resolver handles the issue,
PHPUnit's default resolver is used.

At startup, PHPUnit validates each configured resolver:

- If the class does not exist, a test runner warning is emitted
- If the class does not implement ``PHPUnit\Runner\IssueTriggerResolver\Resolver``, a test runner warning is emitted

Invalid entries are skipped after the warning is emitted and do not prevent the test suite from running.

See :ref:`error-handling.issue-trigger-resolvers` for more information about implementing custom issue trigger resolvers.

.. _appendixes.xml-configuration-file.source.deprecationFilters:

The ``<deprecationFilters>`` Element
------------------------------------

Parent element: ``<source>``

The ``<deprecationFilters>`` element can be used to register custom deprecation filter classes.
A deprecation filter allows you to suppress individual deprecations based on custom logic, for instance
by inspecting the deprecation message, the file and line where it was triggered, or how the deprecation
was triggered (``self``, ``direct``, or ``indirect``).

.. _appendixes.xml-configuration-file.source.deprecationFilters.deprecationFilter:

The ``<deprecationFilter>`` Element
***********************************

Parent element: ``<deprecationFilters>``

.. code-block:: xml

    <deprecationFilters>
        <deprecationFilter className="App\Tests\MyDeprecationFilter"/>
    </deprecationFilters>

The ``className`` attribute must be the fully qualified class name of a class that implements the
``PHPUnit\Runner\DeprecationFilter`` interface and that can be instantiated without arguments.

Multiple filters can be registered:

.. code-block:: xml

    <deprecationFilters>
        <deprecationFilter className="App\Tests\FirstDeprecationFilter"/>
        <deprecationFilter className="App\Tests\SecondDeprecationFilter"/>
    </deprecationFilters>

A deprecation is ignored as soon as one of the registered filters returns ``true`` for it.

At startup, PHPUnit validates each configured filter:

- If the class does not exist, a test runner warning is emitted
- If the class does not implement ``PHPUnit\Runner\DeprecationFilter``, a test runner warning is emitted

Invalid entries are skipped after the warning is emitted and do not prevent the test suite from running.

See :ref:`error-handling.deprecation-filters` for more information about implementing custom deprecation filters.

.. _appendixes.xml-configuration-file.source.identifyIssueTrigger:

The ``identifyIssueTrigger`` Attribute
--------------------------------------

Possible values: ``true`` or ``false`` (default: ``true``)

Configures whether PHPUnit identifies how an issue was triggered: by first-party code in first-party code (``self``), by first-party code in third-party code (``direct``), or by third-party code (``indirect``).

Identifying the trigger of an issue requires static analysis of the project's source code files and therefore has a noticeable impact on performance. When this attribute is set to ``false``, PHPUnit does not perform this analysis and all issues are treated as if it was unknown whether they were triggered by first-party code or third-party code. Settings that depend on trigger identification, such as ``ignoreSelfDeprecations``, ``ignoreDirectDeprecations``, ``ignoreIndirectDeprecations``, ``failOnSelfDeprecation``, ``failOnDirectDeprecation``, and ``failOnIndirectDeprecation``, then have no effect. PHPUnit emits a warning when one of these settings is enabled while the identification of issue triggers is disabled.

See :ref:`error-handling.failing-on-deprecations-by-trigger` for details.


.. _appendixes.xml-configuration-file.source.ignoreSelfDeprecations:

The ``ignoreSelfDeprecations`` Attribute
----------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

Ignore deprecations (``E_DEPRECATED`` and ``E_USER_DEPRECATED``) triggered by first-party code in first-party code.


.. _appendixes.xml-configuration-file.source.ignoreDirectDeprecations:

The ``ignoreDirectDeprecations`` Attribute
------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

Ignore deprecations (``E_DEPRECATED`` and ``E_USER_DEPRECATED``) triggered by first-party code in third-party code.


.. _appendixes.xml-configuration-file.source.ignoreIndirectDeprecations:

The ``ignoreIndirectDeprecations`` Attribute
--------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``, suggested: ``true``)

Ignore deprecations (``E_DEPRECATED`` and ``E_USER_DEPRECATED``) triggered by third-party code.


.. _appendixes.xml-configuration-file.source.restrictNotices:

The ``restrictNotices`` Attribute
---------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

Restricts the reporting of ``E_STRICT``, ``E_NOTICE``, and ``E_USER_NOTICE``
`errors <https://www.php.net/manual/en/errorfunc.constants.php>`_ to the
list of the project's source code files.


.. _appendixes.xml-configuration-file.source.restrictWarnings:

The ``restrictWarnings`` Attribute
----------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

Restricts the reporting of ``E_WARNING`` and ``E_USER_WARNING``
`errors <https://www.php.net/manual/en/errorfunc.constants.php>`_ to the
list of the project's source code files.


.. _appendixes.xml-configuration-file.source.baseline:

The ``baseline`` Attribute
--------------------------

Possible values: string

The baseline file to be used when running the test suite.


.. _appendixes.xml-configuration-file.source.ignoreSuppressionOfDeprecations:

The ``ignoreSuppressionOfDeprecations`` Attribute
-------------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

Ignore the suppression (using the ``@`` operator) of ``E_USER_DEPRECATED``
`errors <https://www.php.net/manual/en/errorfunc.constants.php>`_.


.. _appendixes.xml-configuration-file.source.ignoreSuppressionOfPhpDeprecations:

The ``ignoreSuppressionOfPhpDeprecations`` Attribute
----------------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

Ignore the suppression (using the ``@`` operator) of ``E_DEPRECATED``
`errors <https://www.php.net/manual/en/errorfunc.constants.php>`_.


.. _appendixes.xml-configuration-file.source.ignoreSuppressionOfErrors:

The ``ignoreSuppressionOfErrors`` Attribute
-------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

Ignore the suppression (using the ``@`` operator) of ``E_USER_ERROR``
`errors <https://www.php.net/manual/en/errorfunc.constants.php>`_.


.. _appendixes.xml-configuration-file.source.ignoreSuppressionOfNotices:

The ``ignoreSuppressionOfNotices`` Attribute
--------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

Ignore the suppression (using the ``@`` operator) of ``E_USER_NOTICE``
`errors <https://www.php.net/manual/en/errorfunc.constants.php>`_.


.. _appendixes.xml-configuration-file.source.ignoreSuppressionOfPhpNotices:

The ``ignoreSuppressionOfPhpNotices`` Attribute
-----------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

Ignore the suppression (using the ``@`` operator) of ``E_STRICT`` and ``E_NOTICE``
`errors <https://www.php.net/manual/en/errorfunc.constants.php>`_.


.. _appendixes.xml-configuration-file.source.ignoreSuppressionOfWarnings:

The ``ignoreSuppressionOfWarnings`` Attribute
---------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

Ignore the suppression (using the ``@`` operator) of ``E_USER_WARNING``
`errors <https://www.php.net/manual/en/errorfunc.constants.php>`_.


.. _appendixes.xml-configuration-file.source.ignoreSuppressionOfPhpWarnings:

The ``ignoreSuppressionOfPhpWarnings`` Attribute
------------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

Ignore the suppression (using the ``@`` operator) of ``E_WARNING``
`errors <https://www.php.net/manual/en/errorfunc.constants.php>`_.


.. _appendixes.xml-configuration-file.testImpactAnalysis:

The ``<testImpactAnalysis>`` Element
====================================

Parent element: ``<phpunit>``

The ``<testImpactAnalysis>`` element and its children can be used to configure :ref:`test impact analysis <test-impact-analysis>`:

.. code-block:: xml

    <testImpactAnalysis>
        <watch>
            <directory>config</directory>
            <file>.env.testing</file>
        </watch>

        <addedFilesAreReachedThroughChanges>
            <include>
                <directory>src</directory>
            </include>

            <exclude>
                <directory>src/Listeners</directory>
            </exclude>
        </addedFilesAreReachedThroughChanges>
    </testImpactAnalysis>

The recording of test impact data is enabled using the :ref:`recordTestImpactData <appendixes.xml-configuration-file.phpunit.recordTestImpactData>` attribute of the ``<phpunit>`` element.


.. _appendixes.xml-configuration-file.testImpactAnalysis.watch:

The ``<watch>`` Element
-----------------------

Parent element: ``<testImpactAnalysis>``

Configures files that are not part of the project's source code files and for which a change is nevertheless noticed. When such a file changed or was added, the tests that are recorded as depending on it are run and, when there is no such test, every test is run (see :ref:`test-impact-analysis.dependencies.watched-files`).

.. code-block:: xml

    <watch>
        <directory>config</directory>
        <directory suffix=".yaml">resources</directory>
        <file>.env.testing</file>
    </watch>

The example shown above instructs PHPUnit to watch all files with ``.php`` suffix in the ``config`` directory and its sub-directories, all files with ``.yaml`` suffix in the ``resources`` directory and its sub-directories, and the ``.env.testing`` file.

The PHP files in the directories of the test suites that are not test files are watched without being configured here.


.. _appendixes.xml-configuration-file.testImpactAnalysis.addedFilesAreReachedThroughChanges:

The ``<addedFilesAreReachedThroughChanges>`` Element
----------------------------------------------------

Parent element: ``<testImpactAnalysis>``

Configures the files that, when they are added, can only affect a test through another file that was changed to use them. A file that is added and that is configured here does not cause every test to be run when only the tests that are affected by a change are run (see :ref:`test-impact-analysis.dependencies.added-files`).

The files are configured using the child elements ``<include>`` and ``<exclude>``.

A change to what is configured here causes test impact data that was recorded before to be discarded.


.. _appendixes.xml-configuration-file.testImpactAnalysis.include:

The ``<include>`` Element
-------------------------

Parent element: ``<addedFilesAreReachedThroughChanges>``

Configures a set of files that, when they are added, can only affect a test through another file that was changed to use them.

.. code-block:: xml

    <include>
        <directory>src</directory>
    </include>

The example shown above instructs PHPUnit to not run every test because a file with ``.php`` suffix was added to the ``src`` directory or to one of its sub-directories.


.. _appendixes.xml-configuration-file.testImpactAnalysis.exclude:

The ``<exclude>`` Element
-------------------------

Parent element: ``<addedFilesAreReachedThroughChanges>``

Configures a set of files to be excluded from the files that are configured using ``<include>``.

.. code-block:: xml

    <include>
        <directory>src</directory>
    </include>

    <exclude>
        <directory>src/Listeners</directory>
        <file>src/Kernel.php</file>
    </exclude>

The example shown above instructs PHPUnit to run every test when a file with ``.php`` suffix is added to the ``src/Listeners`` directory or to one of its sub-directories, for instance because the classes in this directory are discovered by looking at the file system.


.. _appendixes.xml-configuration-file.testImpactAnalysis.directory:

The ``<directory>`` Element
---------------------------

Parent elements: ``<watch>``, ``<include>``, ``<exclude>``

Configures a directory and its sub-directories.

The ``prefix`` Attribute
************************

Possible values: string

Configures a prefix-based filter that is applied to the names of files in the directory and its sub-directories.

The ``suffix`` Attribute
************************

Possible values: string (default: ``'.php'``)

Configures a suffix-based filter that is applied to the names of files in the directory and its sub-directories.


.. _appendixes.xml-configuration-file.testImpactAnalysis.file:

The ``<file>`` Element
----------------------

Parent elements: ``<watch>``, ``<include>``, ``<exclude>``

Configures a file.


.. _appendixes.xml-configuration-file.coverage:

The ``<coverage>`` Element
==========================

Parent element: ``<phpunit>``

The ``<coverage>`` element and its children can be used to configure code coverage:

.. code-block:: xml

    <coverage includeUncoveredFiles="true"
              branchCoverage="false"
              pathCoverage="false"
              ignoreDeprecatedCodeUnits="true"
              disableCodeCoverageIgnore="true">
        <!-- ... -->
    </coverage>

The ``includeUncoveredFiles`` Attribute
---------------------------------------

Possible values: ``true`` or ``false`` (default: ``true``)

When set to ``true``, all source code files that are configured to be considered for code coverage analysis will be included in the code coverage report(s). This includes source code files that are not executed while the tests are running.

The ``ignoreDeprecatedCodeUnits`` Attribute
-------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether code units annotated with ``@deprecated`` should be ignored from code coverage.

The ``branchCoverage`` Attribute
--------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

When set to ``true``, line coverage and branch coverage data will be collected, processed, and reported. This requires a code coverage driver that supports branch coverage. Branch Coverage is currently only implemented by Xdebug.

This attribute has no effect when ``pathCoverage`` is set to ``true``, as path coverage implies branch coverage.

The ``pathCoverage`` Attribute
------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

When set to ``false``, only line coverage data will be collected, processed, and reported, unless ``branchCoverage`` is set to ``true``.

When set to ``true``, line coverage, branch coverage, and path coverage data will be collected, processed, and reported. This requires a code coverage driver that supports path coverage. Path Coverage is currently only implemented by Xdebug.

.. _appendixes.xml-configuration-file.coverage.driver:

The ``driver`` Attribute
------------------------

By default, PHPUnit automatically selects a code coverage driver from the drivers that are available in the current runtime environment (for instance, Xdebug or PCOV).

The ``driver`` attribute can be used to configure a custom code coverage driver class that PHPUnit should use instead of selecting one automatically:

.. code-block:: xml

    <coverage driver="My\Custom\Driver">
        <!-- ... -->
    </coverage>

The configured class must

* exist and be autoloadable,
* extend ``SebastianBergmann\CodeCoverage\Driver\Driver``, and
* be instantiable (not be ``abstract``).

When PHPUnit instantiates the configured driver class, it inspects the constructor of the class:

* When the constructor has at least one required parameter, PHPUnit passes the code coverage ``SebastianBergmann\CodeCoverage\Filter`` object as the first argument.
* Otherwise, the class is instantiated without arguments.

After the driver has been instantiated, PHPUnit configures its granularity according to the ``branchCoverage`` and ``pathCoverage`` attributes.

A driver that counts how often a line was executed, and not only whether it was executed at all, should override the ``collectsHitCounts()`` method of ``SebastianBergmann\CodeCoverage\Driver\Driver`` and return ``true``. These hit counts are reported in the :ref:`code coverage report in PHPUnit XML format <appendixes.xml-configuration-file.coverage.report.xml>`.

Here is an example of a custom code coverage driver whose constructor receives the ``Filter`` object:

.. code-block:: php

    <?php declare(strict_types=1);
    namespace My\Custom;

    use SebastianBergmann\CodeCoverage\Data\RawCodeCoverageData;
    use SebastianBergmann\CodeCoverage\Driver\Driver as CodeCoverageDriver;
    use SebastianBergmann\CodeCoverage\Filter;

    final class Driver extends CodeCoverageDriver
    {
        private readonly Filter $filter;

        public function __construct(Filter $filter)
        {
            $this->filter = $filter;
        }

        public function name(): string
        {
            return 'My Custom Driver';
        }

        public function version(): string
        {
            return '1.0.0';
        }

        public function start(): void
        {
            // ...
        }

        public function stop(): RawCodeCoverageData
        {
            // ...
        }
    }

.. note::

   ``RawCodeCoverageData`` is an internal implementation detail that is not covered by the backward compatibility promise for ``phpunit/php-code-coverage``. This might change in the future, but for the time being, implementors of custom coverage drivers must realize that they are dealing with library internals.

The ``disableCodeCoverageIgnore`` Attribute
-------------------------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

This attribute configures whether metadata to ignore code should be ignored.

.. _appendixes.xml-configuration-file.coverage.report:

The ``<report>`` Element
------------------------

Parent element: ``<coverage>``

Configures the code coverage reports to be generated.

.. code-block:: xml

    <report>
        <clover outputFile="clover.xml"/>
        <cobertura outputFile="cobertura.xml"/>
        <crap4j outputFile="crap4j.xml" threshold="50"/>
        <html outputDirectory="html-coverage" lowUpperBound="50" highLowerBound="90"/>
        <jsonl outputDirectory="jsonl-coverage" gapsOnly="false"/>
        <openclover outputFile="openclover.xml"/>
        <php outputFile="coverage.php"/>
        <text outputFile="coverage.txt" showUncoveredFiles="false" showOnlySummary="true"/>
        <xml outputDirectory="xml-coverage" includeSource="true"/>
    </report>


.. _appendixes.xml-configuration-file.coverage.report.clover:

The ``<clover>`` Element
************************

Parent element: ``<report>``

Configures a code coverage report in Clover XML format.

The ``outputFile`` Attribute
++++++++++++++++++++++++++++

Possible values: string

The file to which the Clover XML report is written.

.. _appendixes.xml-configuration-file.coverage.report.cobertura:

The ``<cobertura>`` Element
***************************

Parent element: ``<report>``

Configures a code coverage report in Cobertura XML format.

The ``outputFile`` Attribute
++++++++++++++++++++++++++++

Possible values: string

The file to which the Cobertura XML report is written.

.. _appendixes.xml-configuration-file.coverage.report.crap4j:

The ``<crap4j>`` Element
************************

Parent element: ``<report>``

Configures a code coverage report in Crap4J XML format.

The ``outputFile`` Attribute
++++++++++++++++++++++++++++

Possible values: string

The file to which the Crap4J XML report is written.

The ``threshold`` Attribute
+++++++++++++++++++++++++++

Possible values: integer (default: ``30``)


.. _appendixes.xml-configuration-file.coverage.report.html:

The ``<html>`` Element
**********************

Parent element: ``<report>``

Configures a code coverage report in HTML format.

The ``outputDirectory`` Attribute
+++++++++++++++++++++++++++++++++

Possible values: string

The directory to which the HTML report is written.

When this attribute is not set, the ``--coverage-html`` :ref:`command-line option <appendixes.cli-options.code-coverage>` must be used to specify the output directory.

The ``classView`` Attribute
+++++++++++++++++++++++++++

Possible values: ``true`` or ``false`` (default: ``true``)

Whether the class view is rendered. The class view shows code coverage information aggregated by classes, traits, and functions.

The ``fileView`` Attribute
++++++++++++++++++++++++++

Possible values: ``true`` or ``false`` (default: ``true``)

Whether the file view is rendered. The file view shows code coverage information organized by directories and files, including line-by-line coverage highlighting.

The class view and the file view cannot both be disabled. When both ``classView`` and ``fileView`` are set to ``false``, PHPUnit emits a warning and renders both views.

The ``lowUpperBound`` Attribute
+++++++++++++++++++++++++++++++

Possible values: integer (default: ``50``)

The upper bound of what should be considered "low coverage".

The ``highLowerBound`` Attribute
++++++++++++++++++++++++++++++++

Possible values: integer (default: ``90``)

The lower bound of what should be considered "high coverage".

The ``colorSuccessHigh`` Attribute
++++++++++++++++++++++++++++++++++

Possible values: string (default: ``#8cb4d5``)

The color used to indicate that a line of code is covered by small (and larger) tests, for instance.

The ``colorSuccessMedium`` Attribute
++++++++++++++++++++++++++++++++++++

Possible values: string (default: ``#b3d1e8``)

The color used to indicate that a line of code is covered by medium (and large) tests, for instance.

The ``colorSuccessLow`` Attribute
+++++++++++++++++++++++++++++++++

Possible values: string (default: ``#d6e6f2``)

The color used to indicate that a line of code is covered by large tests, for instance.

The ``colorSuccessBar`` Attribute
+++++++++++++++++++++++++++++++++

Possible values: string (default: ``#1a73b4``)

The color used for the "success" portion of coverage progress bars.

The ``colorWarning`` Attribute
++++++++++++++++++++++++++++++

Possible values: string (default: ``#fdf0d5``)

The color used to indicate that a line of code cannot be covered, for instance.

The ``colorWarningBar`` Attribute
+++++++++++++++++++++++++++++++++

Possible values: string (default: ``#e5a100``)

The color used for the "warning" portion of coverage progress bars.

The ``colorDanger`` Attribute
++++++++++++++++++++++++++++++

Possible values: string (default: ``#fad4c0``)

The color used to indicate that a line of code can be covered but is not covered, for instance.

The ``colorDangerBar`` Attribute
++++++++++++++++++++++++++++++++

Possible values: string (default: ``#d45500``)

The color used for the "danger" portion of coverage progress bars.

The ``colorBreadcrumbs`` Attribute
++++++++++++++++++++++++++++++++++

Possible values: string (default: ``#eef1f5``)

The color used for the breadcrumb navigation in the HTML report.

The ``colorSuccessHighDark`` Attribute
++++++++++++++++++++++++++++++++++++++

Possible values: string (default: ``#2a4a6b``)

The dark-mode variant of ``colorSuccessHigh``.

The ``colorSuccessMediumDark`` Attribute
++++++++++++++++++++++++++++++++++++++++

Possible values: string (default: ``#2d4f6e``)

The dark-mode variant of ``colorSuccessMedium``.

The ``colorSuccessLowDark`` Attribute
+++++++++++++++++++++++++++++++++++++

Possible values: string (default: ``#1e3550``)

The dark-mode variant of ``colorSuccessLow``.

The ``colorSuccessBarDark`` Attribute
+++++++++++++++++++++++++++++++++++++

Possible values: string (default: ``#1560a0``)

The dark-mode variant of ``colorSuccessBar``.

The ``colorWarningDark`` Attribute
++++++++++++++++++++++++++++++++++

Possible values: string (default: ``#3d3010``)

The dark-mode variant of ``colorWarning``.

The ``colorWarningBarDark`` Attribute
+++++++++++++++++++++++++++++++++++++

Possible values: string (default: ``#b88a00``)

The dark-mode variant of ``colorWarningBar``.

The ``colorDangerDark`` Attribute
+++++++++++++++++++++++++++++++++

Possible values: string (default: ``#371e09``)

The dark-mode variant of ``colorDanger``.

The ``colorDangerBarDark`` Attribute
++++++++++++++++++++++++++++++++++++

Possible values: string (default: ``#b54400``)

The dark-mode variant of ``colorDangerBar``.

The ``colorBreadcrumbsDark`` Attribute
++++++++++++++++++++++++++++++++++++++

Possible values: string (default: ``#22272e``)

The dark-mode variant of ``colorBreadcrumbs``.

The ``customCssFile`` Attribute
+++++++++++++++++++++++++++++++

Possible values: string

The path to a custom CSS file.

.. _appendixes.xml-configuration-file.coverage.report.jsonl:

The ``<jsonl>`` Element
***********************

Parent element: ``<report>``

Configures a code coverage report in JSONL format.

This report reports the code that was not covered, rather than every executable line, and
exports the mapping of tests to the code they execute. It is intended to be consumed by tooling.
See :ref:`code-coverage.jsonl-report` for the format of the three files it writes.

The ``outputDirectory`` Attribute
+++++++++++++++++++++++++++++++++

Possible values: string

The directory to which the JSONL report is written.

The ``gapsOnly`` Attribute
++++++++++++++++++++++++++

Possible values: ``true`` or ``false`` (default: ``false``)

Configures whether ``coverage.jsonl`` only reports what is not covered. When this is set to
``true``, a file that has nothing that is not covered has no record, and a method or function
that is covered is not listed. See :ref:`code-coverage.jsonl-report.gaps-only`.

.. _appendixes.xml-configuration-file.coverage.report.openclover:

The ``<openclover>`` Element
****************************

Parent element: ``<report>``

Configures a code coverage report in OpenClover XML format.

The ``outputFile`` Attribute
++++++++++++++++++++++++++++

Possible values: string

The file to which the OpenClover XML report is written.

.. _appendixes.xml-configuration-file.coverage.report.php:

The ``<php>`` Element
*********************

Parent element: ``<report>``

Configures a code coverage report in PHP format.

The ``outputFile`` Attribute
++++++++++++++++++++++++++++

Possible values: string

The file to which the PHP report is written.


.. _appendixes.xml-configuration-file.coverage.report.text:

The ``<text>`` Element
**********************

Parent element: ``<report>``

Configures a code coverage report in text format.

The ``outputFile`` Attribute
++++++++++++++++++++++++++++

Possible values: string

The file to which the text report is written.

The ``showUncoveredFiles`` Attribute
++++++++++++++++++++++++++++++++++++

Possible values: ``true`` or ``false`` (default: ``false``)

The ``showOnlySummary`` Attribute
+++++++++++++++++++++++++++++++++

Possible values: ``true`` or ``false`` (default: ``false``)


.. _appendixes.xml-configuration-file.coverage.report.xml:

The ``<xml>`` Element
*********************

Parent element: ``<report>``

Configures a code coverage report in PHPUnit XML format.

For each line of code that was executed, this report records the tests that executed it.
The ``count`` attribute of a ``<covered>`` element expresses how often the respective test
executed the line:

.. code-block:: xml

    <line nr="22">
      <covered by="BankAccountTest::testBalanceCannotBecomeNegative" count="1"/>
      <covered by="BankAccountTest::testDepositWithdrawMoney" count="3"/>
    </line>

A code coverage driver does not have to collect how often a line was executed. Neither Xdebug
nor PCOV does, and for a driver that does not, ``count`` is ``1`` for every line that was
executed by the respective test. A :ref:`custom code coverage driver
<appendixes.xml-configuration-file.coverage.driver>` that counts executions can report exact
hit counts.

The report includes branch and path coverage when this data was collected
(see :ref:`code-coverage.metrics`):

.. code-block:: xml

    <totals>
      <lines total="33" comments="0" code="33" executable="11" executed="8" percent="72.72"/>
      <branches count="8" tested="6" percent="75.00"/>
      <paths count="6" tested="2" percent="33.33"/>
      <!-- ... -->
    </totals>
    <class name="Example\Calculator" start="4" executable="11" executed="8" crap="16.67" executableBranches="8" executedBranches="6" executablePaths="6" executedPaths="2">
      <!-- ... -->
    </class>

- The ``branchCoverage`` attribute of the ``<build>`` element in ``index.xml`` tells whether
  branch coverage data was collected.

- The ``<totals>`` element of a file or directory has ``<branches>`` and ``<paths>`` elements
  with ``count``, ``tested``, and ``percent`` attributes. These elements are left out for a file
  or directory for which no branch coverage data is available. For a directory, their
  ``filesWithoutData`` attribute tells for how many of its files no such data is available.

- The ``<class>``, ``<trait>``, ``<method>``, and ``<function>`` elements have
  ``executableBranches``, ``executedBranches``, ``executablePaths``, and ``executedPaths``
  attributes when branch coverage data is available for them.

The numbers of paths are ``0`` when branch coverage was collected without path coverage.

The ``outputDirectory`` Attribute
+++++++++++++++++++++++++++++++++

Possible values: string

The directory to which the PHPUnit XML report is written.

The ``includeSource`` Attribute
+++++++++++++++++++++++++++++++

Possible values: ``true`` or ``false`` (default: ``true``)

Configures whether the source code of the covered files is included in the report.
Setting this to ``false`` significantly reduces the size of the generated report.


.. _appendixes.xml-configuration-file.logging:

The ``<logging>`` Element
=========================

Parent element: ``<phpunit>``

The ``<logging>`` element and its children can be used to configure the logging of the test execution.

.. code-block:: xml

    <logging>
        <json outputFile="result.json"/>
        <junit outputFile="junit.xml"/>
        <otr outputFile="otr.xml" includeGitInformation="false"/>
        <teamcity outputFile="teamcity.txt"/>
        <testdoxHtml outputFile="testdox.html"/>
        <testdoxText outputFile="testdox.txt"/>
    </logging>


.. _appendixes.xml-configuration-file.logging.json:

The ``<json>`` Element
----------------------

Parent element: ``<logging>``

Configures a logfile with the result of the test run as a single JSON document.

The document records what was run and how the test run ended and lists everything that is not a test that simply passed (see :ref:`textui.json`).

The ``outputFile`` Attribute
****************************

Possible values: string

The file to which the result of the test run in JSON format is written.


.. _appendixes.xml-configuration-file.logging.junit:

The ``<junit>`` Element
-----------------------

Parent element: ``<logging>``

Configures a test result logfile in JUnit XML format.

The ``outputFile`` Attribute
****************************

Possible values: string

The file to which the test result logfile in JUnit XML format is written.


.. _appendixes.xml-configuration-file.logging.otr:

The ``<otr>`` Element
---------------------

Parent element: ``<logging>``

Configures a test result logfile in Open Test Reporting (OTR) XML format.

The logfile contains the receipt of the test run, which records what was run and how the run ended (see :ref:`textui.receipt`).

The ``outputFile`` Attribute
****************************

Possible values: string

The file to which the test result logfile in Open Test Reporting XML format is written.

The ``includeGitInformation`` Attribute
***************************************

Possible values: ``true`` or ``false`` (default: ``false``)

Configures whether information about the Git repository the tests are run in is included in the report.


.. _appendixes.xml-configuration-file.logging.teamcity:

The ``<teamcity>`` Element
--------------------------

Parent element: ``<logging>``

Configures a test result logfile in TeamCity format.

The ``outputFile`` Attribute
****************************

Possible values: string

The file to which the test result logfile in TeamCity format is written.


.. _appendixes.xml-configuration-file.logging.testdoxHtml:

The ``<testdoxHtml>`` Element
-----------------------------

Parent element: ``<logging>``

Configures a test result logfile in TestDox HTML format.

The ``outputFile`` Attribute
****************************

Possible values: string

The file to which the test result logfile in TestDox HTML format is written.


.. _appendixes.xml-configuration-file.logging.testdoxText:

The ``<testdoxText>`` Element
-----------------------------

Parent element: ``<logging>``

Configures a test result logfile in TestDox text format.

The ``outputFile`` Attribute
****************************

Possible values: string

The file to which the test result logfile in TestDox text format is written.


.. _appendixes.xml-configuration-file.propertyBasedTesting:

The ``<propertyBasedTesting>`` Element
======================================

Parent element: ``<phpunit>``

This element configures how :ref:`properties <property-based-testing>` are checked.

.. code-block:: xml

    <propertyBasedTesting examples="100"
                          examplesMultiplier="1"
                          maximumShrinkingAttempts="1000"
                          examplesCheckedUntilHealthIsAssumed="10"
                          maximumRejectedExamplesUntilHealthIsAssumed="50"
                          maximumTooLargeExamplesUntilHealthIsAssumed="20"/>

The XML configuration above corresponds to the default behaviour.

.. _appendixes.xml-configuration-file.propertyBasedTesting.examples:

The ``examples`` Attribute
--------------------------

Possible values: positive integer (default: ``100``)

The number of generated examples that a property is checked with when it does not specify this number with the ``#[Property]`` attribute.

This configuration can be overridden for a single run using the ``--property-examples`` CLI option.

.. _appendixes.xml-configuration-file.propertyBasedTesting.examplesMultiplier:

The ``examplesMultiplier`` Attribute
------------------------------------

Possible values: positive integer (default: ``1``)

The number that the number of examples of every property is multiplied by, including the properties that specify the number of their examples with the ``#[Property]`` attribute.

This configuration can be overridden for a single run using the ``--property-examples-multiplier`` CLI option.

.. _appendixes.xml-configuration-file.propertyBasedTesting.maximumShrinkingAttempts:

The ``maximumShrinkingAttempts`` Attribute
------------------------------------------

Possible values: non-negative integer (default: ``1000``)

The maximum number of attempts to :ref:`shrink the counterexample <property-based-testing.falsified-properties.shrinking>` of a property that was falsified.

When set to ``0`` then counterexamples are not shrunk.

This configuration can be overridden for a single run using the ``--property-maximum-shrinking-attempts`` CLI option.

.. _appendixes.xml-configuration-file.propertyBasedTesting.examplesCheckedUntilHealthIsAssumed:

The ``examplesCheckedUntilHealthIsAssumed`` Attribute
-----------------------------------------------------

Possible values: non-negative integer (default: ``10``)

PHPUnit stops generating examples for a property, and considers the property risky, when too many of the generated examples are :ref:`rejected <property-based-testing.generating-arguments.assume>` or are too large before the property was checked with this number of examples. Once the property was checked with this number of examples, its generators are assumed to be healthy.

When set to ``0`` then this check is disabled.

.. _appendixes.xml-configuration-file.propertyBasedTesting.maximumRejectedExamplesUntilHealthIsAssumed:

The ``maximumRejectedExamplesUntilHealthIsAssumed`` Attribute
-------------------------------------------------------------

Possible values: positive integer (default: ``50``)

The number of rejected examples at which PHPUnit stops generating examples for a property that was not yet checked with the number of examples that is configured with ``examplesCheckedUntilHealthIsAssumed``.

.. _appendixes.xml-configuration-file.propertyBasedTesting.maximumTooLargeExamplesUntilHealthIsAssumed:

The ``maximumTooLargeExamplesUntilHealthIsAssumed`` Attribute
-------------------------------------------------------------

Possible values: positive integer (default: ``20``)

The number of examples that were rejected because they are too large, for instance because they are nested too deeply, at which PHPUnit stops generating examples for a property that was not yet checked with the number of examples that is configured with ``examplesCheckedUntilHealthIsAssumed``.


.. _appendixes.xml-configuration-file.groups:

The ``<groups>`` Element
========================

Parent element: ``<phpunit>``

The ``<groups>`` element and its ``<include>``, ``<exclude>``, and ``<group>`` children can be used to select groups of tests marked with the ``Group`` attribute (documented in :ref:`appendixes.attributes.Group`) that should (not) be run:

.. code-block:: xml

    <groups>
      <include>
        <group>name</group>
      </include>
      <exclude>
        <group>name</group>
      </exclude>
    </groups>

The example shown above is equivalent to invoking the PHPUnit test runner with ``--group name --exclude-group name``.

A ``<group>`` element can combine several group names with ``+`` to select the tests that are in all of them, just as ``--group`` and ``--exclude-group`` can (see :ref:`textui.selecting-tests.group`):

.. code-block:: xml

    <groups>
      <include>
        <group>database+slow</group>
      </include>
    </groups>

The example shown above selects only the tests that are in the group ``database`` and in the group ``slow``.

.. _appendixes.xml-configuration-file.extensions:

The ``<extensions>`` Element
============================

Parent element: ``<phpunit>``

The ``<extensions>`` element and its ``<bootstrap>`` children can be used to register test runner extensions.

.. _appendixes.xml-configuration-file.extensions.bootstrap:

The ``<bootstrap>`` Element
---------------------------

Parent element: ``<extensions>``

.. code-block:: xml

    <extensions>
        <bootstrap class="Vendor\ExampleExtensionForPhpunit\Extension"/>
    </extensions>

.. _appendixes.xml-configuration-file.extensions.extension.arguments:

The ``<parameter>`` Element
***************************

Parent element: ``<bootstrap>``

The ``<parameter>`` element can be used to configure parameters that are passed
to the extension for bootstrapping.

.. code-block:: xml

    <extensions>
        <bootstrap class="Vendor\ExampleExtensionForPhpunit\Extension">
            <parameter name="message" value="the-message"/>
        </bootstrap>
    </extensions>

.. _appendixes.xml-configuration-file.php:

The ``<php>`` Element
=====================

Parent element: ``<phpunit>``

The ``<php>`` element and its children can be used to configure PHP settings, constants, and global variables. It can also be used to prepend the ``include_path``.

.. _appendixes.xml-configuration-file.php.includePath:

The ``<includePath>`` Element
-----------------------------

Parent element: ``<php>``

This element can be used to prepend a path to the ``include_path``.

.. _appendixes.xml-configuration-file.php.ini:

The ``<ini>`` Element
---------------------

Parent element: ``<php>``

This element can be used to set a PHP configuration setting using ``ini_set()``.

.. code-block:: xml

    <php>
      <ini name="foo" value="bar"/>
    </php>

The XML configuration above corresponds to the following PHP code:

.. code-block:: php

    ini_set('foo', 'bar');

.. admonition:: Note

   Because the ``<ini>`` element uses ``ini_set()`` internally, it can only be used for PHP configuration
   settings that can be changed at runtime. PHP configuration settings that can only be set in a
   configuration file (``php.ini``, for instance) or on the command line (using PHP's ``-d`` option) cannot
   be set using the ``<ini>`` element.

.. _appendixes.xml-configuration-file.php.const:

The ``<const>`` Element
-----------------------

Parent element: ``<php>``

This element can be used to set a global constant.

.. code-block:: xml

    <php>
      <const name="foo" value="bar"/>
    </php>

The XML configuration above corresponds to the following PHP code:

.. code-block:: php

    define('foo', 'bar');

.. _appendixes.xml-configuration-file.php.var:

The ``<var>`` Element
---------------------

Parent element: ``<php>``

This element can be used to set a global variable.

.. code-block:: xml

    <php>
      <var name="foo" value="bar"/>
    </php>

The XML configuration above corresponds to the following PHP code:

.. code-block:: php

    $GLOBALS['foo'] = 'bar';

.. _appendixes.xml-configuration-file.php.env:

The ``<env>`` Element
---------------------

Parent element: ``<php>``

This element can be used to set an environment variable. The variable is set
in the super-global array ``$_ENV`` and, using ``putenv()``, in the environment
of the PHP process that runs PHPUnit.

.. code-block:: xml

    <php>
      <env name="foo" value="bar"/>
    </php>

The XML configuration above corresponds to the following PHP code:

.. code-block:: php

    $_ENV['foo'] = 'bar';
    putenv('foo=bar');

Because the variable is set in the environment of the PHP process that runs
PHPUnit, it is inherited by the processes that this process starts. These
include the processes that are used to run tests in isolation.

PHP populates ``$_SERVER`` with the environment variables that exist when a
process is started, unless ``variables_order`` is configured to not include
``S``. A variable that is set using ``<env>`` is therefore not available in
``$_SERVER`` in the process that set it, but it is available in ``$_SERVER``
in the processes that this process starts, for instance when a test is run in
isolation.

By default, environment variables are not overwritten if they exist already.
To force overwriting existing variables, use the ``force`` attribute:

.. code-block:: xml

    <php>
      <env name="foo" value="bar" force="true"/>
    </php>

.. _appendixes.xml-configuration-file.php.get:

The ``<get>`` Element
---------------------

Parent element: ``<php>``

This element can be used to set a value in the super-global array ``$_GET``.

.. code-block:: xml

    <php>
      <get name="foo" value="bar"/>
    </php>

The XML configuration above corresponds to the following PHP code:

.. code-block:: php

    $_GET['foo'] = 'bar';

.. _appendixes.xml-configuration-file.php.post:

The ``<post>`` Element
----------------------

Parent element: ``<php>``

This element can be used to set a value in the super-global array ``$_POST``.

.. code-block:: xml

    <php>
      <post name="foo" value="bar"/>
    </php>

The XML configuration above corresponds to the following PHP code:

.. code-block:: php

    $_POST['foo'] = 'bar';

.. _appendixes.xml-configuration-file.php.cookie:

The ``<cookie>`` Element
------------------------

Parent element: ``<php>``

This element can be used to set a value in the super-global array ``$_COOKIE``.

.. code-block:: xml

    <php>
      <cookie name="foo" value="bar"/>
    </php>

The XML configuration above corresponds to the following PHP code:

.. code-block:: php

    $_COOKIE['foo'] = 'bar';

.. _appendixes.xml-configuration-file.php.server:

The ``<server>`` Element
------------------------

Parent element: ``<php>``

This element can be used to set a value in the super-global array ``$_SERVER``.

.. code-block:: xml

    <php>
      <server name="foo" value="bar"/>
    </php>

The XML configuration above corresponds to the following PHP code:

.. code-block:: php

    $_SERVER['foo'] = 'bar';

.. _appendixes.xml-configuration-file.php.files:

The ``<files>`` Element
-----------------------

Parent element: ``<php>``

This element can be used to set a value in the super-global array ``$_FILES``.

.. code-block:: xml

    <php>
      <files name="foo" value="bar"/>
    </php>

The XML configuration above corresponds to the following PHP code:

.. code-block:: php

    $_FILES['foo'] = 'bar';

.. _appendixes.xml-configuration-file.php.request:

The ``<request>`` Element
-------------------------

Parent element: ``<php>``

This element can be used to set a value in the super-global array ``$_REQUEST``.

.. code-block:: xml

    <php>
      <request name="foo" value="bar"/>
    </php>

The XML configuration above corresponds to the following PHP code:

.. code-block:: php

    $_REQUEST['foo'] = 'bar';

.. _appendixes.xml-configuration-file.php.verbatim:

The ``verbatim`` Attribute
--------------------------

Possible values: ``true`` or ``false`` (default: ``false``)

By default, the values ``"true"`` and ``"false"`` are converted to the corresponding
``bool`` values before they are set:

.. code-block:: xml

    <php>
      <var name="foo" value="true"/>
    </php>

The XML configuration above corresponds to the following PHP code:

.. code-block:: php

    $GLOBALS['foo'] = true;

The ``verbatim`` attribute can be used to set the value as the ``string`` it is written as instead:

.. code-block:: xml

    <php>
      <var name="foo" value="true" verbatim="true"/>
    </php>

The XML configuration above corresponds to the following PHP code:

.. code-block:: php

    $GLOBALS['foo'] = 'true';

This attribute is supported by the ``<var>``, ``<env>``, ``<get>``, ``<post>``, ``<cookie>``,
``<server>``, ``<files>``, and ``<request>`` elements.

.. admonition:: Note

   Values set using the ``<env>`` element are converted to ``string`` by PHP when they are set.
   Without ``verbatim``, ``<env name="foo" value="true"/>`` therefore results in ``$_ENV['foo']``
   being ``"1"``, the ``string`` representation of ``true``, rather than ``"true"``.

