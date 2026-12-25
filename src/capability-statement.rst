

.. _appendixes.capability-statement:

********************
Capability Statement
********************

This appendix states what PHPUnit's test runner does to the environment in which it is run:
which code it executes, which processes it starts, which network connections it opens, and
which files it writes.

It is written for those who have to decide whether the ``phpunit`` command may be run
automatically and without supervision, for instance in a continuous integration pipeline or by a
coding agent.

.. admonition:: PHPUnit is not a sandbox

   This statement covers PHPUnit itself. The bootstrap scripts, extensions, and tests that
   PHPUnit is asked to load are arbitrary PHP code. That code can do everything the PHP process
   is allowed to do, and PHPUnit does not restrict it. Isolating the process, for instance its
   access to the file system and to the network, is the responsibility of the environment in
   which PHPUnit is run.


.. _appendixes.capability-statement.code:

Code That Is Executed
=====================

PHPUnit executes code from the following sources and from no others:

Composer's autoloader
   When PHPUnit is :ref:`installed using Composer <installation>`, the ``vendor/autoload.php``
   script of the project is loaded. This also loads the files that the project and its
   dependencies have configured to be loaded with the autoloader. This happens for every
   invocation of ``phpunit``, whatever the options.

Bootstrap scripts
   The script configured with the ``--bootstrap`` option or the
   :ref:`bootstrap <appendixes.xml-configuration-file.phpunit.bootstrap>` attribute of the
   ``<phpunit>`` element, and the scripts configured with the ``bootstrap`` attribute of
   :ref:`<testsuite> <appendixes.xml-configuration-file.testsuites.testsuite>` elements.

Extensions for the test runner
   The classes configured with the ``--extension`` option or the
   :ref:`\<extensions\> <appendixes.xml-configuration-file.extensions>` element. The
   ``--no-extensions`` option prevents this. PHPUnit does not load the PHP Archive (PHAR) of an
   extension itself.

Test files
   The files that are searched for tests, as selected on the command-line or in the
   :ref:`\<testsuites\> <appendixes.xml-configuration-file.testsuites>` element. A test file is
   loaded, and its data providers are called, when the test suite is built. This happens before
   the first test is run, and it also happens when tests are only listed, for instance with
   ``--list-tests``.

PHPT tests
   The ``--FILE--``, ``--SKIPIF--``, and ``--CLEAN--`` sections of a
   :ref:`PHPT test <appendixes.phpt>`, each in a PHP process of its own.

The :ref:`\<php\> <appendixes.xml-configuration-file.php>` element of the XML configuration file
and the ``-d`` and ``--include-path`` options do not execute code. They do change the
configuration of PHP, its ``include_path``, constants, global variables, and environment
variables, and thereby the conditions under which the code listed above is executed.

When tests are :ref:`run in parallel <parallel-test-execution>`, Composer's autoloader and the
bootstrap scripts are also loaded in each
:ref:`worker process <parallel-test-execution.workers>`, as are the test files of the tests
that the worker runs. The extensions for the test runner that are
:ref:`implemented for this <extending-phpunit.extending-the-test-runner.child-processes>`
are bootstrapped there as well.

No code from the sources listed above, with the exception of Composer's autoloader, is executed
when PHPUnit is invoked with ``--help``, ``--version``, ``--atleast-version``,
``--check-version``, ``--check-php-configuration``, ``--generate-configuration``,
``--migrate-configuration``, ``--validate-configuration``, or
``--show-effective-configuration``.

The ``--show-effective-configuration`` option
(see :ref:`appendixes.configuration.show-effective-configuration`) can therefore be used to
inspect which bootstrap scripts, extensions, test files, and targets for output a configuration
names before any of it is used. The first two sections of its output, ``Executes`` and
``Writes``, list these and mark each path that is not inside the working directory.


.. _appendixes.capability-statement.processes:

Processes That Are Started
==========================

PHPUnit starts the following processes and no others:

The PHP binary
   The PHP binary that PHPUnit itself is run with is started for each test that is run in a
   separate process (see ``--process-isolation`` in :ref:`appendixes.cli-options.execution`,
   :ref:`appendixes.attributes.RunInSeparateProcess`, and
   :ref:`appendixes.attributes.RunTestsInSeparateProcesses`), for each section of a
   :ref:`PHPT test <appendixes.phpt>` that is executed, and for each
   :ref:`worker process <parallel-test-execution.workers>` of a test run that is requested
   with ``--parallel``, including the workers that replace others. Before the first of these
   processes is started, the PHP binary is started to find out which settings and extensions
   have to be passed on to them. When code coverage is collected and the executable lines of
   the files that are analysed for code coverage are determined from their bytecode
   (see :ref:`code-coverage.executable-lines`), the PHP binary is also started to have OPcache
   compile, but not execute, these files. When a time limit for the test run is configured
   using ``--timeout``, the PHP binary is also started, on systems other than Windows, to watch
   over the test runner (see :ref:`textui.time-limit.test-run-that-does-not-end`). This
   process does not execute code from the sources listed above. When the time limit was
   exceeded and the test runner does not react, it terminates the processes that the test
   runner started, the processes started by those, and, as a last resort, the test runner.

``ps``
   The process that watches over the test runner when ``--timeout`` is used invokes ``ps`` to
   find the processes that the test runner started, on systems that do not have the ``/proc``
   file system, when the time limit was exceeded and the test runner did not react.

``git``
   Git is invoked to read the remote, branch, commit, and status of the working directory when
   the ``--include-git-information`` option is used together with ``--log-otr``, and to read the
   commit that is checked out when the ``--random-seed-from-git-commit`` option is used. It is
   also invoked with ``describe`` to determine PHPUnit's version number when PHPUnit is run
   from a Git checkout of its own repository rather than from a release.

Commands that report the number of CPU cores
   When ``--parallel auto`` is used, commands of the operating system are invoked to find out
   how many CPU cores are available: ``nproc``, ``getconf``, ``lscpu``, or ``sysctl``, and on
   Windows ``wmic``, ``powershell``, or ``reg``.

``dot``
   The ``dot`` command of `Graphviz <https://graphviz.org/>`_ is invoked to render control flow
   graphs when a code coverage report in HTML format is generated and path coverage data has
   been collected (see ``--path-coverage`` in :ref:`appendixes.cli-options.code-coverage`).

``stty``
   On Windows ``mode CON``. It is invoked to find out the width of the terminal for ``--help``
   and when ``max`` is configured for the number of
   :ref:`columns <appendixes.xml-configuration-file.phpunit.columns>`.


.. _appendixes.capability-statement.network:

Network Access
==============

PHPUnit does not access the network when it runs tests. There are two cases in which PHPUnit
itself opens a network connection:

``--check-version``
   PHPUnit requests the number of the latest version from ``https://phar.phpunit.de/`` and then
   exits without running tests.

``socket://`` targets
   When the target of ``--log-json``, ``--log-junit``, ``--log-teamcity``, ``--testdox-html``, or
   ``--testdox-text``, or of the corresponding element of the
   :ref:`\<logging\> <appendixes.xml-configuration-file.logging>` element, has the form
   ``socket://<host>:<port>``, then PHPUnit opens a TCP connection to that host and port and
   writes the log to it. When the connection cannot be opened, a test runner warning is
   triggered and the log is not written.

The targets of logs and reports are otherwise opened with PHP's functions for files. PHPUnit does
not verify that such a target is a path in the local file system: a target that names a
`stream wrapper <https://www.php.net/manual/en/wrappers.php>`_ of PHP that accesses the network
is handed to that stream wrapper.


.. _appendixes.capability-statement.files:

Files That Are Written
======================

PHPUnit writes the files listed in this section and no others. It does not change or delete the
files that it reads: the XML configuration file (with the exception of
``--migrate-configuration``), test files, the files of the code under test, and baseline files.


.. _appendixes.capability-statement.files.output:

Output That Is Requested
------------------------

A file or directory is only written to the target that is given for it on the command-line or in
the XML configuration file, and only when it is requested. A file that already exists is
overwritten. For most logs and code coverage reports, directories that are missing are created.

- Logs: ``--log-otr``, ``--log-json``, ``--log-junit``, ``--log-teamcity``, ``--testdox-html``,
  ``--testdox-text``, and ``--log-events-text`` (see :ref:`textui.logging`) as well as the
  :ref:`\<logging\> <appendixes.xml-configuration-file.logging>` element
- Code coverage reports: ``--coverage-clover``, ``--coverage-cobertura``, ``--coverage-crap4j``,
  ``--coverage-html``, ``--coverage-jsonl``, ``--coverage-openclover``, ``--coverage-php``,
  ``--coverage-text``, and ``--coverage-xml`` (see :ref:`appendixes.cli-options.code-coverage`)
  as well as the :ref:`\<report\> <appendixes.xml-configuration-file.coverage.report>` element.
  ``--coverage-html``, ``--coverage-jsonl``, and ``--coverage-xml`` write a directory of files.
- ``--generate-baseline`` writes a baseline file
- ``--list-tests-xml`` writes a list of tests
- ``--generate-configuration`` writes ``phpunit.xml`` to the current working directory
- ``--migrate-configuration`` copies the XML configuration file to a file with the additional
  suffix ``.bak`` and then overwrites the XML configuration file


.. _appendixes.capability-statement.files.state:

State That Is Kept Between Runs
-------------------------------

Test run history
   The status and duration of each test, and the counterexamples of
   :ref:`properties <property-based-testing>` that were falsified, are added to an SQLite
   database at the end of a run, unless this is disabled with
   ``--do-not-record-test-run-history`` or the
   :ref:`recordTestRunHistory <appendixes.xml-configuration-file.phpunit.recordTestRunHistory>`
   attribute, which also explains how long they are kept. The file is ``test-run-history`` in
   the cache directory. When no cache directory is configured, it is
   ``.phpunit.result.cache`` in the directory of the XML configuration file or, when no XML
   configuration file is used, in the directory of the ``phpunit`` script. While SQLite writes
   to this file, it uses a temporary file in the same directory that has the same name with
   ``-journal`` appended, and deletes it afterwards. When the database cannot be written, a
   test runner warning is triggered.

Test index
   An index of the test files is written to ``test-index`` in the cache directory when this is
   enabled with ``--cache-test-index`` or the
   :ref:`cacheTestIndex <appendixes.xml-configuration-file.phpunit.cacheTestIndex>` attribute
   of the ``<phpunit>`` element. It is not written when no cache directory is configured.

Test impact data
   What each test depends on is written to ``test-impact-data`` in the cache directory at the
   end of a run when this is enabled with ``--record-test-impact-data``,
   ``--derive-test-impact-data-from-coverage-targets``, or the
   :ref:`recordTestImpactData <appendixes.xml-configuration-file.phpunit.recordTestImpactData>`
   and
   :ref:`deriveTestImpactDataFromCoverageTargets <appendixes.xml-configuration-file.phpunit.deriveTestImpactDataFromCoverageTargets>`
   attributes (see :ref:`test-impact-analysis`). It is not written when no cache directory is
   configured.

Cache for static analysis
   The results of the static analysis that is performed for code coverage are written when
   code coverage is collected and for ``--warm-coverage-cache``. The directory is
   ``code-coverage`` in the cache directory. When no cache directory is configured, it is
   ``phpunit-code-coverage-cache-<user>`` in the operating system's directory for temporary
   files, where ``<user>`` is the ID of the current user (on Windows
   ``phpunit-code-coverage-cache``). On systems other than Windows, this directory is created
   so that only the current user can access it, and it is not used when another user owns it
   or can write to it. When the directory cannot be created or cannot be written to, the
   results are not cached and a test runner warning is triggered. ``--warm-coverage-cache``
   ends with an error message that names the directory in this case.

The :ref:`cache directory <appendixes.xml-configuration-file.phpunit.cacheDirectory>` is created
as soon as it is configured, whether or not something is written to it. This is done when the
configuration is loaded, and therefore also by an invocation that does not run tests, such as
``--list-tests`` or ``--show-effective-configuration``. Tests are not run when the cache
directory cannot be created or cannot be written to: the test run then ends with an error
message and the shell exit code ``2`` before the bootstrap script, the test runner extensions,
or the tests are loaded.


.. _appendixes.capability-statement.files.temporary:

Temporary Files
---------------

PHP processes that PHPUnit starts
   PHPUnit passes code and data to a test that is run in a separate process, and receives the
   result of that test, through files in the operating system's directory for temporary files.
   It communicates in the same way with the
   :ref:`worker processes <parallel-test-execution.workers>` of a test run that is requested
   with ``--parallel``. The code of a :ref:`PHPT test <appendixes.phpt>` that has a
   ``--STDIN--`` section is passed to its process in the same way, too. The names of these
   files start with ``phpunit_``. PHPUnit deletes each of them when it is no longer needed, at
   the latest when the process that it was created for has finished, with one exception: a
   file with the list of the files of the code under test is created once per invocation of
   ``phpunit`` and is deleted when PHPUnit exits.

PHPT tests and code coverage
   While code coverage is collected, PHPUnit creates a directory for each
   :ref:`PHPT test <appendixes.phpt>` in the operating system's directory for temporary files
   for the time that this test is run. The name of this directory is ``phpunit-phpt-`` followed
   by a random string, and only the current user can access it. PHPUnit writes two files to
   this directory and deletes them, and the directory, when the test has finished.

Anonymous temporary files
   PHPUnit also uses temporary files that have no name it could pass on, for instance to
   capture output that is written with ``error_log()``. Such a file is created in the operating
   system's directory for temporary files and is removed automatically when PHPUnit closes it.
