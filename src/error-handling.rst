

.. _error-handling:

**************
Error Handling
**************

PHPUnit's test runner registers an `error handler <https://www.php.net/manual/en/function.set-error-handler.php>`_ and processes
``E_DEPRECATED``, ``E_USER_DEPRECATED``, ``E_NOTICE``, ``E_USER_NOTICE``, ``E_STRICT``, ``E_WARNING``, and ``E_USER_WARNING``
errors. We will use the term "issues" to refer to ``E_DEPRECATED``, ``E_USER_DEPRECATED``, ``E_NOTICE``, ``E_USER_NOTICE``,
``E_STRICT``, ``E_WARNING``, and ``E_USER_WARNING`` errors for the remainder of this chapter.

``E_STRICT`` was deprecated in PHP 8.4. On PHP versions where ``E_STRICT`` errors still exist, PHPUnit processes
them as if they were ``E_NOTICE`` errors.

The error handler also processes ``E_USER_ERROR`` errors. These are not issues in the sense used in this chapter,
they are handled differently (see :ref:`error-handling.e-user-error`).

The error handler is active while a test is running and only processes issues triggered by test code or code that is
called from test code. It ignores issues triggered by PHPUnit's own code as well as code from PHPUnit's dependencies.
Issues that are triggered while the test suite is loaded, before the first test is run, are processed separately
(see :ref:`error-handling.issues-outside-of-tests`).

.. admonition:: Other error handlers

   When PHPUnit's test runner becomes aware (after it called ``set_error_handler()`` to register its error handler)
   that another error handler was registered then it keeps its error handler active and calls the previously
   registered error handler before it processes an issue. Consequently, the features described in this chapter
   remain available when you use your own error handler. The return value of the previously registered error
   handler does not prevent PHPUnit's test runner from processing an issue. While the previously registered
   error handler runs, ``error_reporting()`` returns the value it would return without PHPUnit's test runner,
   so error handlers that check ``error_reporting()`` dynamically (also to respect the ``@`` operator) behave
   as they do in production.

   When the previously registered error handler throws an exception, for instance to turn errors into exceptions,
   then this exception replaces the error: PHPUnit's test runner does not process an issue and the exception
   propagates into the test, where it can be expected using ``expectException()``, for example. Be aware that this
   also applies to deprecations: when the previously registered error handler throws an exception for
   ``E_DEPRECATED`` or ``E_USER_DEPRECATED`` errors then a test that triggers such an error will be reported
   as errored instead of as having triggered a deprecation.

   The ``#[WithoutErrorHandler]`` attribute can be used to disable PHPUnit's error handler for a test method
   so that only the previously registered error handler is active while the test method is run.

.. admonition:: Your own error handler should follow best practices

   Your own error handler should ignore errors emitted by code it is not responsible for, for instance PHPUnit's code.

The error handler emits events that are, for instance, subscribed to and used by the default progress and result printers
as well as loggers.

Here is the code that we will use for the examples in the remainder of this chapter:

.. parsed-literal::

    .
    ├── phpunit.xml
    ├── src
    │   └── FirstPartyClass.php
    ├── tests
    │   └── FirstPartyClassTest.php
    └── vendor
        ├── autoload.php
        └── ThirdPartyClass.php

    4 directories, 5 files

.. literalinclude:: examples/error-handling/deprecation/tests/FirstPartyClassTest.php
   :caption: tests/FirstPartyClassTest.php
   :language: php

.. literalinclude:: examples/error-handling/deprecation/src/FirstPartyClass.php
   :caption: src/FirstPartyClass.php
   :language: php

.. literalinclude:: examples/error-handling/deprecation/vendor/ThirdPartyClass.php
   :caption: vendor/ThirdPartyClass.php
   :language: php

.. literalinclude:: examples/error-handling/deprecation/default.xml
   :caption: phpunit.xml
   :language: xml


PHPUnit's test runner prints ``D``, ``N``, and ``W``, respectively, for tests that execute code which triggers an issue
(``D`` for deprecations, ``N`` for notices, and ``W`` for warnings).

Shown below is the default output PHPUnit's test runner prints for the example shown above:

.. parsed-literal::

    $ ./tools/phpunit
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.10
    Configuration: /path/to/example/phpunit.xml

    DD                                                                  1 / 1 (100%)

    Time: 00:00.002, Memory: 8.00 MB

    OK, but there were issues!
    Tests: 2, Assertions: 2, Deprecations: 2.

Detailed information, for instance which issue was triggered where, is only printed when ``--display-deprecations``, ``--display-phpunit-deprecations``, ``--display-phpunit-notices``, ``--display-errors``, ``--display-notices``, ``--display-warnings``, or ``--display-all-issues`` is used:

.. parsed-literal::

    $ ./tools/phpunit --display-deprecations
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.10
    Configuration: /path/to/example/phpunit.xml

    DD                                                                  1 / 1 (100%)

    Time: 00:00.002, Memory: 8.00 MB

    2 tests triggered 2 deprecations:

    1) /path/to/vendor/ThirdPartyClass.php:10
    deprecation in third-party code

    Triggered by:

    * example\\FirstPartyClassTest::testOne
      /path/to/tests/FirstPartyClassTest.php:17

    * example\\FirstPartyClassTest::testTwo
      /path/to/tests/FirstPartyClassTest.php:22

    2) /path/to/src/FirstPartyClass.php:13
    deprecation in first-party code

    Triggered by:

    * example\\FirstPartyClassTest::testOne
      /path/to/tests/FirstPartyClassTest.php:17

    * example\\FirstPartyClassTest::testTwo
      /path/to/tests/FirstPartyClassTest.php:22

    OK, but there were issues!
    Tests: 2, Assertions: 2, Deprecations: 2.

Each of these CLI options has a corresponding attribute on the ``<phpunit>`` element of the XML configuration file,
for instance ``displayDetailsOnTestsThatTriggerDeprecations``
(see :ref:`appendixes.xml-configuration-file.phpunit.displayDetailsOnTestsThatTriggerDeprecations`).

By default, issues do not affect the shell exit code: it indicates success even when the tests triggered issues.
The :ref:`failOnDeprecation <appendixes.xml-configuration-file.phpunit.failOnDeprecation>`,
:ref:`failOnNotice <appendixes.xml-configuration-file.phpunit.failOnNotice>`, and
:ref:`failOnWarning <appendixes.xml-configuration-file.phpunit.failOnWarning>` attributes as well as the
:ref:`failOnAllIssues <appendixes.xml-configuration-file.phpunit.failOnAllIssues>` attribute (and the corresponding
``--fail-on-*`` CLI options) can be used to let the test runner exit with a shell exit code that indicates failure
when issues were triggered. Enabling one of these settings implicitly enables the display of the corresponding
issue details.

.. _error-handling.triggering-tests-limit:

Limiting the list of triggering tests
=====================================

By default, the details printed for an issue list every test that triggered it, as shown above. In a large test suite,
a deprecation in code that is used by many tests can easily be triggered by hundreds of tests, which makes the output
long and hard to read.

The ``--triggering-tests-limit <n>`` CLI option and the
:ref:`triggeringTestsLimit <appendixes.xml-configuration-file.phpunit.triggeringTestsLimit>` attribute on the
``<phpunit>`` element of the XML configuration file group the tests that triggered an issue and limit the list
printed for each issue to ``n`` entries. Shown below is the output for a test suite with eight tests in two test
classes, ``OneTest`` and ``TwoTest``:

.. parsed-literal::

    $ ./tools/phpunit --display-deprecations --triggering-tests-limit 1
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.10
    Configuration: /path/to/example/phpunit.xml

    DDDDDDDD                                                            8 / 8 (100%)

    Time: 00:00.002, Memory: 8.00 MB

    8 tests triggered 2 deprecations:

    1) /path/to/vendor/ThirdPartyClass.php:10
    deprecation in third-party code

    Triggered 6 times (direct) by 5 tests in 2 test classes:

    * example\\OneTest (3 tests, 4 times)
    * ... 1 more test class

    2) /path/to/src/FirstPartyClass.php:13
    deprecation in first-party code

    Triggered 3 times (self) by 3 tests:

    * example\\OneTest::testWithDataProvider (3 data sets)

    OK, but there were issues!
    Tests: 8, Assertions: 8, Deprecations: 2.

The deprecation in third-party code was triggered six times by five test methods that are declared in two test
classes. Because there are more test methods than entries allowed, these test methods are grouped by test class.
``OneTest`` is listed first because its three tests triggered the deprecation four times. The other test class is
only counted. The deprecation in first-party code was triggered by a test method that uses a data provider with three
data sets, which are listed as a single entry.

The list of triggering tests is built according to these rules:

* Tests that use data from a data provider are grouped by test method: a test method is listed once, not once per data set
* When there are more test methods than ``n`` and these test methods are declared in more than one test class, they are grouped by test class
* The entries are sorted by the number of times they triggered the issue, most often first. Only the first ``n`` entries are printed, the remaining entries are summarized in a final line such as ``... 3 more tests`` or ``... 1 more test class``
* The details in parentheses after an entry state how many data sets or tests it represents and, when this is more than the number of tests, how many times the issue was triggered
* For deprecations, the line before the list states how the deprecation was triggered (``self``, ``direct``, or ``indirect``, see :ref:`error-handling.failing-on-deprecations-by-trigger`) when this could be identified. When a deprecation was triggered in different ways, the number of times for each of them is shown, for instance ``(2 self, 1 direct)``

In addition, the issues themselves are sorted by the number of times they were triggered, most often first.

The limit also applies to the compact output (see :ref:`textui.output.alternative-formats.compact`):

.. parsed-literal::

    --- DEPRECATION: /path/to/vendor/ThirdPartyClass.php:10
      deprecation in third-party code
      Triggered 6 times (direct) by 5 tests in 2 test classes
      Triggered by: example\\OneTest (3 tests, 4 times)
      Triggered by: ... 1 more test class

The default value, ``0``, disables grouping and limiting: every test that triggered an issue is listed individually.
As a value passed using the CLI option takes precedence over the XML configuration file, ``--triggering-tests-limit 0``
can be used to list all tests for a single test run even when a limit is configured in the XML configuration file.

Limiting issues to "your code"
==============================

A common problem is that dependencies in ``vendor`` trigger deprecation warnings, notices, or warnings that clutter your test output.
The reporting of issues can be limited to "your code" so that you only see issues that originate from code you are responsible for.

First, you need to configure what you consider "your code" using the ``<source>`` element in your XML configuration file (see :ref:`appendixes.xml-configuration-file.source`).
Then you can use the following attributes on the ``<source>`` element to filter issues:

* ``ignoreIndirectDeprecations="true"`` ignores ``E_DEPRECATED`` and ``E_USER_DEPRECATED`` triggered by third-party code (e.g. code in ``vendor``)
* ``restrictNotices="true"`` ignores ``E_NOTICE``, ``E_USER_NOTICE``, and ``E_STRICT`` triggered by third-party code
* ``restrictWarnings="true"`` ignores ``E_WARNING`` and ``E_USER_WARNING`` triggered by third-party code

Here is a configuration that only reports issues from your own code:

.. literalinclude:: examples/error-handling/deprecation/your-code.xml
   :caption: phpunit.xml
   :language: xml

Here is what the output of PHPUnit's test runner will look like after we configured (see above) it to restrict the
reporting of issues to our own code:

.. parsed-literal::

    $ ./tools/phpunit --display-deprecations
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.5.10
    Configuration: /path/to/example/phpunit.xml

    DD                                                                  1 / 1 (100%)

    Time: 00:00.002, Memory: 8.00 MB

    2 tests triggered 2 deprecations:

    1) /path/to/vendor/ThirdPartyClass.php:10
    deprecation in third-party code

    Triggered by:

    * example\\FirstPartyClassTest::testOne
      /path/to/tests/FirstPartyClassTest.php:17

    * example\\FirstPartyClassTest::testTwo
      /path/to/tests/FirstPartyClassTest.php:22

    2) /path/to/src/FirstPartyClass.php:13
    deprecation in first-party code

    Triggered by:

    * example\\FirstPartyClassTest::testOne
      /path/to/tests/FirstPartyClassTest.php:17

    OK, but there were issues!
    Tests: 2, Assertions: 2, Deprecations: 2.

As you can see in the output shown above, deprecations triggered by third-party code located in the
``vendor`` directory are not reported anymore.

The following attributes can be used on the ``<source>`` element to configure how PHPUnit
uses the information what your code is:

* :ref:`appendixes.xml-configuration-file.source.ignoreSelfDeprecations` setting can be used to ignore deprecations triggered by first-party code in first-party code
* :ref:`appendixes.xml-configuration-file.source.ignoreDirectDeprecations` setting can be used to ignore deprecations triggered by first-party code in third-party code
* :ref:`appendixes.xml-configuration-file.source.ignoreIndirectDeprecations` setting can be used to ignore deprecations triggered by third-party code
* :ref:`appendixes.xml-configuration-file.source.restrictNotices` setting can be used to ignore notices in third-party code
* :ref:`appendixes.xml-configuration-file.source.restrictWarnings` setting can be used to ignore warnings in third-party code

PHPUnit only identifies how an issue was triggered when the ``<source>`` element is configured. This identification
can also be disabled explicitly by setting ``identifyIssueTrigger="false"`` on the ``<source>`` element
(see :ref:`appendixes.xml-configuration-file.source.identifyIssueTrigger`). When trigger identification is disabled,
all issues are treated as if it was unknown whether they were triggered by first-party code or third-party code:
the ``ignoreSelfDeprecations``, ``ignoreDirectDeprecations``, and ``ignoreIndirectDeprecations`` settings as well as
the trigger-specific ``failOn*Deprecation`` settings discussed below have no effect. The ``restrictNotices`` and
``restrictWarnings`` settings are not affected by this: they only consider the location where the issue was triggered.


.. _error-handling.failing-on-deprecations-by-trigger:

Failing on deprecations based on how they are triggered
=======================================================

The ``failOnDeprecation`` setting (see :ref:`appendixes.xml-configuration-file.phpunit.failOnDeprecation`)
and the ``--fail-on-deprecation`` CLI option are all-or-nothing: when they are used, every deprecation that
is reported causes PHPUnit's test runner to exit with a shell exit code that indicates failure.

This is not always what you want. Deprecations triggered by first-party code in first-party code (``self``)
or by first-party code in third-party code (``direct``) are deprecations that you can act on by changing your
own code. Deprecations triggered by third-party code in third-party code (``indirect``) are usually outside
of your control: you may want to see them without letting them fail the test run.

When PHPUnit can identify how a deprecation was triggered, which requires the ``<source>`` element
(see :ref:`appendixes.xml-configuration-file.source`) to be configured, the shell exit code can be
controlled separately for each trigger type:

* the :ref:`failOnSelfDeprecation <appendixes.xml-configuration-file.phpunit.failOnSelfDeprecation>` attribute and the ``--fail-on-self-deprecation`` / ``--do-not-fail-on-self-deprecation`` CLI options control failing on deprecations triggered by first-party code in first-party code
* the :ref:`failOnDirectDeprecation <appendixes.xml-configuration-file.phpunit.failOnDirectDeprecation>` attribute and the ``--fail-on-direct-deprecation`` / ``--do-not-fail-on-direct-deprecation`` CLI options control failing on deprecations triggered by first-party code in third-party code
* the :ref:`failOnIndirectDeprecation <appendixes.xml-configuration-file.phpunit.failOnIndirectDeprecation>` attribute and the ``--fail-on-indirect-deprecation`` / ``--do-not-fail-on-indirect-deprecation`` CLI options control failing on deprecations triggered by third-party code

These settings are overrides that are layered on top of ``failOnDeprecation``:

* By default, each trigger type follows the ``failOnDeprecation`` setting.
* Configuring ``failOnSelfDeprecation="true"``, ``failOnDirectDeprecation="true"``, or ``failOnIndirectDeprecation="true"`` (or using the corresponding ``--fail-on-*`` CLI option) enables failing on deprecations of that trigger type even when ``failOnDeprecation`` is not enabled.
* Using ``--do-not-fail-on-self-deprecation``, ``--do-not-fail-on-direct-deprecation``, or ``--do-not-fail-on-indirect-deprecation`` exempts deprecations of that trigger type from failing the test run even when ``failOnDeprecation`` or ``failOnAllIssues`` is enabled.
* Deprecations that are not classified as ``self``, ``direct``, or ``indirect`` (for instance deprecations triggered by test code, or deprecations for which no trigger could be identified) always follow the ``failOnDeprecation`` setting.

Configuring ``failOnSelfDeprecation="false"``, ``failOnDirectDeprecation="false"``, or ``failOnIndirectDeprecation="false"``
in the XML configuration file cannot exempt a trigger type when ``failOnDeprecation`` is enabled: only the
``--do-not-fail-on-*`` CLI options can do that. So that this conflict does not go unnoticed, PHPUnit emits a test
runner warning for such a setting that has no effect, for example ``failOnSelfDeprecation="false" has no effect
because failOnDeprecation is enabled. Use the --do-not-fail-on-self-deprecation CLI option instead``.

Here is a configuration for a common workflow: deprecations that you can act on (``self`` and ``direct``)
fail the test run while indirect deprecations are only reported:

.. literalinclude:: examples/error-handling/deprecation/fail-on-trigger.xml
   :caption: phpunit.xml
   :language: xml

The same effect can be achieved on the command line by combining ``--fail-on-deprecation`` with
``--do-not-fail-on-indirect-deprecation``.

A deprecation that is exempted from failing the test run is still counted and still displayed: the test
runner prints "OK, but there were issues!", but the shell exit code indicates success. Like
``failOnDeprecation``, the trigger-specific settings implicitly enable the display of deprecation details.

Together with the ``ignoreSelfDeprecations``, ``ignoreDirectDeprecations``, and ``ignoreIndirectDeprecations``
attributes on the ``<source>`` element that were discussed earlier in this chapter, each trigger type
supports three states: a deprecation can be reported and fail the test run, it can be reported without
failing the test run, or it can be ignored entirely.


Ignoring issue suppression
==========================

By default, the error handler registered by PHPUnit's test runner respects the suppression operator (``@``).
This means that issues triggered using ``@trigger_error()``, for example, will not be reported by the
default progress and result printers.

The suppression of issues using the suppression operator (``@``) can be ignored by configuration settings
in PHPUnit's XML configuration file:

* :ref:`appendixes.xml-configuration-file.source.ignoreSuppressionOfDeprecations` setting can be used to ignore the suppression of ``E_USER_DEPRECATED`` issues
* :ref:`appendixes.xml-configuration-file.source.ignoreSuppressionOfPhpDeprecations` setting can be used to ignore the suppression of ``E_DEPRECATED`` issues
* :ref:`appendixes.xml-configuration-file.source.ignoreSuppressionOfNotices` setting can be used to ignore the suppression of ``E_USER_NOTICES`` issues
* :ref:`appendixes.xml-configuration-file.source.ignoreSuppressionOfPhpNotices` setting can be used to ignore the suppression of ``E_NOTICE`` and ``E_STRICT`` issues
* :ref:`appendixes.xml-configuration-file.source.ignoreSuppressionOfWarnings` setting can be used to ignore the suppression of ``E_USER_WARNING`` issues
* :ref:`appendixes.xml-configuration-file.source.ignoreSuppressionOfPhpWarnings` setting can be used to ignore the suppression of ``E_WARNING`` issues
* :ref:`appendixes.xml-configuration-file.source.ignoreSuppressionOfErrors` setting can be used to ignore the suppression of ``E_USER_ERROR`` errors (see :ref:`error-handling.e-user-error`)


Ignoring previously reported issues
===================================

PHPUnit's test runner supports declaring the currently reported list of issues. Issues that are on this so-called baseline
are no longer reported. This allows you to focus on new issues that are triggered by new or changed code.

Only issues, in the sense in which this chapter uses the term, are written to the baseline: deprecations, notices, and
warnings. A test that fails or errors is not an issue. Failures and errors are never written to the baseline and cannot be
ignored using a baseline. When your tests do not trigger any issues then the baseline that is generated is empty.

A test that is known to fail and that cannot be fixed right away can be marked as
:ref:`incomplete <writing-tests-for-phpunit.incomplete-tests>` or
:ref:`skipped <writing-tests-for-phpunit.skipping-tests>` instead.

When you run your test suite using the ``--generate-baseline`` CLI option then PHPUnit's test runner
will write a list of all issues that are triggered to an XML file:

.. parsed-literal::

    $ phpunit --generate-baseline baseline.xml
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.2.10
    Configuration: /path/to/example/phpunit.xml

    D                                                                   1 / 1 (100%)

    Time: 00:00.008, Memory: 4.00 MB

    OK, but there were issues!
    Tests: 1, Assertions: 1, Deprecations: 1.

    Baseline written to /path/to/example/baseline.xml.

When you run your test suite using the ``--use-baseline`` CLI option (or if you have configured a baseline
in your XML configuration file for PHPUnit using the :ref:`appendixes.xml-configuration-file.source.baseline` setting)
then PHPUnit's test runner will use this list of already known issues to ignore them for the current run:

.. parsed-literal::

    $ phpunit --use-baseline baseline.xml
    PHPUnit |version|.0 by Sebastian Bergmann and contributors.

    Runtime:       PHP 8.2.10
    Configuration: /path/to/example/phpunit.xml

    .                                                                   1 / 1 (100%)

    Time: 00:00.007, Memory: 4.00 MB

    OK (1 test, 1 assertion)

    2 issues were ignored by baseline.

The ``--ignore-baseline`` CLI option can be used to ignore a baseline that is configured in the XML configuration
file for a single test run so that all issues are reported again.

Deprecations, notices, and warnings that are triggered by tests are put on the baseline when it is generated.
PHPUnit's own deprecations, notices, and warnings as well as issues triggered outside of tests
(see :ref:`error-handling.issues-outside-of-tests`) are not put on the baseline. Issues that are suppressed using
the suppression operator (``@``) are only put on the baseline when the corresponding ``ignoreSuppressionOf*``
setting (see above) is configured.

Expecting Deprecations (``E_USER_DEPRECATED``)
==============================================

The ``expectUserDeprecationMessage()`` method can be used to expect that an ``E_USER_DEPRECATED``
issue with a specified message is triggered.

.. literalinclude:: examples/error-handling/DeprecationExpectationTest.php
   :caption: Usage of expectUserDeprecationMessage()
   :language: php

Running the test shown above yields the output shown below:

.. literalinclude:: examples/error-handling/DeprecationExpectationTest.php.out

Alternatively, the ``$this->expectUserDeprecationMessageMatches()`` can be used to expect that
an ``E_USER_DEPRECATED`` issue is triggered where the deprecation message matches a specified
regular expression.

This can be used together with the ``#[IgnoreDeprecations]`` attribute to not let the test fail.

The ``#[IgnoreDeprecations]`` attribute (see :ref:`appendixes.attributes.IgnoreDeprecations`) can be used both on
the test class and on the test method and is repeatable. It accepts an optional regular expression as its
``messagePattern`` argument. When a message pattern is specified, only deprecations with a message that matches
the regular expression are ignored. This allows you to ignore the deprecation that a test expects while all other
deprecations triggered by the test are still reported.

.. admonition:: Testing deprecated functionality

   When you deprecate functionality in your code, you want to keep tests for the deprecated code until it is actually removed.
   Use the ``#[IgnoreDeprecations]`` attribute together with ``expectUserDeprecationMessage()`` on tests that directly exercise deprecated functionality.
   This ensures the deprecated code still works as expected, the expected deprecation message is verified, and the test is not reported as having triggered a deprecation.


.. _error-handling.deprecation-triggers:

Wrappers for trigger_error()
============================

Some libraries do not call PHP's ``trigger_error()`` function directly to trigger ``E_USER_DEPRECATED`` issues,
but use a wrapper such as the ``trigger_deprecation()`` function from ``symfony/deprecation-contracts`` or the
``Doctrine\Deprecations\Deprecation::trigger()`` method from ``doctrine/deprecations``. Such a wrapper adds a
stack frame: from PHP's point of view, the deprecation is triggered inside the wrapper, not in the deprecated
code that calls the wrapper.

The ``<deprecationTrigger>`` element (see :ref:`appendixes.xml-configuration-file.source.deprecationTrigger`)
can be used to configure functions and methods as deprecation triggers:

.. code-block:: xml

    <source>
        <include>
            <directory>src</directory>
        </include>

        <deprecationTrigger>
            <function>trigger_deprecation</function>
            <method>Doctrine\Deprecations\Deprecation::trigger</method>
        </deprecationTrigger>
    </source>

Configuring deprecation triggers has two effects on the processing of ``E_USER_DEPRECATED`` issues:

* The location that is reported for a deprecation is the location where the configured wrapper was called,
  not the location inside the wrapper where ``trigger_error()`` was called.
* The stack frames of configured wrappers are ignored when PHPUnit identifies how a deprecation was triggered,
  so that the deprecation is classified based on the code that uses the wrapper.

Functions and methods that are configured as deprecation triggers but are not defined when the configuration is
loaded cause a test runner warning. The ``ignoreUndefinedTriggers`` attribute on the ``<deprecationTrigger>``
element can be used to silently ignore such entries, for instance when a deprecation trigger is provided by a
library that is not installed in all environments.


.. _error-handling.issue-trigger-resolvers:

Custom Issue Trigger Resolvers
==============================

While the ``<deprecationTrigger>`` element (see :ref:`appendixes.xml-configuration-file.source.deprecationTrigger`) allows you to
configure functions and methods that act as wrappers around ``trigger_error()``, some frameworks require more
sophisticated logic to determine the correct caller and callee for issue classification. For these cases, PHPUnit
supports custom issue trigger resolvers.

A custom issue trigger resolver is a class that implements the ``PHPUnit\Runner\IssueTriggerResolver\Resolver`` interface:

.. code-block:: php

    <?php declare(strict_types=1);
    namespace PHPUnit\Runner\IssueTriggerResolver;

    interface Resolver
    {
        /**
         * Return null to defer to the next resolver in the chain.
         *
         * @param list<array{file?: string, line?: int, class?: class-string, function?: string, type?: string, args?: list<mixed>}> $trace
         */
        public function resolve(array $trace, string $message): ?Resolution;
    }

The ``resolve()`` method receives the filtered stack trace and the error message. It must return either:

- A ``PHPUnit\Runner\IssueTriggerResolver\Resolution`` object that specifies the callee and caller file paths
- ``null`` to defer to the next resolver in the chain

The ``Resolution`` class is constructed with two nullable string arguments: the callee file path and the caller file path:

.. code-block:: php

    new Resolution(
        $trace[1]['file'] ?? null, // callee (where the issue originated)
        $trace[2]['file'] ?? null, // caller (what called the code that triggered the issue)
    );

PHPUnit uses these file paths to classify the issue as ``self``, ``direct``, ``indirect``, or ``test``
by checking whether each file belongs to first-party code, third-party code, test code, or PHPUnit itself.

Implementing a custom resolver
------------------------------

Consider a framework that wraps ``trigger_error()`` in its own method:

.. code-block:: php

    namespace Vendor;

    final class Framework
    {
        public function trigger(): void
        {
            @trigger_error('framework deprecation', E_USER_DEPRECATED);
        }
    }

Without a custom resolver, PHPUnit's default resolver uses ``$trace[0]`` as the callee (the file containing
``trigger_error()``) and ``$trace[1]`` as the caller. When the framework method is in the call stack, this
means the framework file is the callee and the first-party code calling it is the caller, which may not
accurately reflect the intended classification.

A custom resolver can inspect the stack trace and adjust the caller/callee accordingly:

.. code-block:: php

    <?php declare(strict_types=1);
    namespace Vendor;

    use PHPUnit\Runner\IssueTriggerResolver\Resolution;
    use PHPUnit\Runner\IssueTriggerResolver\Resolver;

    final class FrameworkResolver implements Resolver
    {
        public function resolve(array $trace, string $message): ?Resolution
        {
            if (isset($trace[0]['file']) && str_contains($trace[0]['file'], 'Framework.php')) {
                return new Resolution(
                    $trace[1]['file'] ?? null,
                    $trace[2]['file'] ?? null,
                );
            }

            return null;
        }
    }

This resolver checks whether the first frame in the stack trace is from the framework. If so, it shifts
the caller/callee by one frame to skip the framework's wrapper. If the condition does not match, it returns
``null`` to let the next resolver (or the default resolver) handle the issue.

Registering a custom resolver
------------------------------

Custom resolvers are registered in PHPUnit's XML configuration file using the
``<issueTriggerResolvers>`` element inside ``<source>`` (see :ref:`appendixes.xml-configuration-file.source.issueTriggerResolvers`):

.. code-block:: xml

    <source>
        <include>
            <directory>src</directory>
        </include>

        <issueTriggerResolvers>
            <issueTriggerResolver className="Vendor\FrameworkResolver"/>
        </issueTriggerResolvers>
    </source>

Multiple resolvers can be registered and are called in the order they are listed. The first resolver that
returns a ``Resolution`` object wins. If all custom resolvers return ``null``, PHPUnit falls back to its
default resolver.


.. _error-handling.deprecation-filters:

Custom Deprecation Filters
==========================

The configuration settings described above let you ignore deprecations based on where they are triggered
(``self``, ``direct``, or ``indirect``). Sometimes you need finer-grained control, for instance to suppress
a particular deprecation message that you cannot fix yet, while still reporting all other deprecations. For
these cases, PHPUnit supports custom deprecation filters.

A custom deprecation filter is a class that implements the ``PHPUnit\Runner\DeprecationFilter`` interface:

.. code-block:: php

    <?php declare(strict_types=1);
    namespace PHPUnit\Runner;

    use PHPUnit\Event\Code\IssueTrigger\IssueTrigger;

    interface DeprecationFilter
    {
        /**
         * Return true to ignore the deprecation, false to let PHPUnit process it.
         */
        public function ignores(string $message, string $file, int $line, IssueTrigger $trigger): bool;
    }

The ``ignores()`` method is called for every ``E_DEPRECATED`` and ``E_USER_DEPRECATED`` issue. It receives:

- ``$message``: the deprecation message
- ``$file``: the file in which the deprecation was triggered
- ``$line``: the line on which the deprecation was triggered
- ``$trigger``: an ``IssueTrigger`` object describing how the deprecation was triggered

The method must return ``true`` to ignore the deprecation or ``false`` to let PHPUnit process it.

A deprecation that is ignored by a filter is treated exactly like a deprecation that is ignored using the
``#[IgnoreDeprecations]`` attribute: it is not shown in the test runner's progress output or in the
deprecation summary, and it does not count towards ``failOnDeprecation`` (see
:ref:`appendixes.xml-configuration-file.phpunit.failOnDeprecation`).

Implementing a custom deprecation filter
----------------------------------------

The following filter ignores a single deprecation message while letting PHPUnit process all other deprecations:

.. code-block:: php

    <?php declare(strict_types=1);
    namespace App\Tests;

    use function str_contains;
    use PHPUnit\Event\Code\IssueTrigger\IssueTrigger;
    use PHPUnit\Runner\DeprecationFilter;

    final class MyDeprecationFilter implements DeprecationFilter
    {
        public function ignores(string $message, string $file, int $line, IssueTrigger $trigger): bool
        {
            return str_contains($message, 'please ignore this deprecation');
        }
    }

The ``$trigger`` argument can be used to make the decision depend on how the deprecation was triggered.
For instance, ``$trigger->isIndirect()`` returns ``true`` when the deprecation was triggered by third-party code.

Registering a custom deprecation filter
---------------------------------------

Custom deprecation filters are registered in PHPUnit's XML configuration file using the
``<deprecationFilters>`` element inside ``<source>`` (see :ref:`appendixes.xml-configuration-file.source.deprecationFilters`):

.. code-block:: xml

    <source>
        <include>
            <directory>src</directory>
        </include>

        <deprecationFilters>
            <deprecationFilter className="App\Tests\MyDeprecationFilter"/>
        </deprecationFilters>
    </source>

Multiple filters can be registered. A deprecation is ignored as soon as one of the registered filters
returns ``true`` for it.


.. _error-handling.e-user-error:

Errors (``E_USER_ERROR``)
=========================

When test code, or code that is called from test code, triggers an ``E_USER_ERROR`` error then PHPUnit's error
handler turns this error into an exception: the execution of the test is aborted at the point where the error
was triggered and the test is reported as errored.

The suppression operator (``@``) does not change this behavior: the test is aborted and reported as errored even
when the ``E_USER_ERROR`` error was suppressed.

Triggering an ``E_USER_ERROR`` error using ``trigger_error()`` has been deprecated in PHP 8.4. Code that uses
``trigger_error($message, E_USER_ERROR)`` should be migrated to throw an exception (or call ``exit()``).


.. _error-handling.issues-outside-of-tests:

Issues triggered outside of tests
=================================

Not all code runs while a test is running: test class files are loaded and data providers are executed while the
test suite is being loaded, before the first test is run. PHPUnit's error handler also processes issues that are
triggered during this phase.

Issues that are triggered while a data provider runs are attributed to the tests that use the data provided by
the data provider: they are reported as if they had been triggered by these tests.

Other issues that are triggered while the test suite is loaded, for instance a deprecation triggered when a test
class file is loaded, cannot be attributed to a test. They are counted and reported separately as issues that
were "triggered outside of tests". The details for these issues are displayed using the same ``--display-*`` CLI
options and ``displayDetailsOn*`` configuration settings that were discussed earlier in this chapter, and they
are considered by the ``failOn*`` settings.

The suppression operator (``@``) is respected for these issues as it is for issues that are triggered by tests:
an issue that is suppressed is not counted and not reported, unless the corresponding ``ignoreSuppressionOf*``
setting that was discussed earlier in this chapter is configured.

The bootstrap script (see :ref:`appendixes.xml-configuration-file.phpunit.bootstrap`) runs before PHPUnit's
error handler is registered: issues triggered by the bootstrap script are not processed by PHPUnit.


Error handlers registered by tests
==================================

PHPUnit's test runner takes a snapshot of the registered error handlers before each test and compares it to the
registered error handlers after the test:

* When a test registers an error handler and does not remove it, the test is considered :ref:`risky <risky-tests.leaked-error-and-exception-handlers>`
  and reported with the message "Test code or tested code did not remove its own error handlers". This check is
  not performed for tests that are run in a separate process.
* When a test removes error handlers that it did not register, for instance PHPUnit's own error handler, the test
  is considered :ref:`risky <risky-tests.leaked-error-and-exception-handlers>` and reported with the message "Test code or tested code removed error
  handlers other than its own".

After each test, PHPUnit's test runner restores the error handlers that were registered before the test so that
subsequent tests are not affected.


Disabling PHPUnit's error handler
=================================

When you want to test your own `error handler <https://www.php.net/manual/en/function.set-error-handler.php>`_
or want to test that unit of code under test triggers an expected issue, for instance, the error handler
registered by PHPUnit's test runner will interfere with what you want to achieve.

The ``#[WithoutErrorHandler]`` attribute can be used in such a case to disable PHPUnit's error handler for
a test method.

Disabling PHPUnit's error handler is also required when the code under test relies on ``error_get_last()`` or
``error_reporting()``: while PHPUnit's error handler is active, errors that it processes are not reported by
``error_get_last()`` and ``error_reporting()`` returns a masked value so that PHP itself does not report errors
that PHPUnit's error handler already processes.

Be aware that features of PHPUnit that rely on its error handler, meaning everything discussed in this chapter,
do not work for a test method that uses the ``#[WithoutErrorHandler]`` attribute.
