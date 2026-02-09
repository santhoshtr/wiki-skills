/**
 * QUnit tests for MyExtension.
 *
 * These tests verify JavaScript functionality using MediaWiki's QUnit integration.
 * Tests run automatically when visiting Special:JavaScriptTest/qunit.
 *
 * @file
 */

QUnit.module("ext.myextension", QUnit.newMwEnvironment(), function (hooks) {
  // Setup before each test
  hooks.beforeEach(function () {
    // Set up test configuration
    mw.config.set({
      wgMyExtensionEnabled: true,
      wgMyExtensionSetting: "test-value",
    });
  });

  // Teardown after each test
  hooks.afterEach(function () {
    // Clean up if needed
  });

  /**
   * Test that the module loads correctly.
   */
  QUnit.test("Module loads and exports expected interface", function (assert) {
    var myModule = require("ext.myextension.module");

    assert.strictEqual(typeof myModule, "object", "Module exports an object");
    assert.strictEqual(typeof myModule.init, "function", "init method exists");
    assert.strictEqual(
      typeof myModule.doSomething,
      "function",
      "doSomething method exists",
    );
  });

  /**
   * Test module initialization.
   */
  QUnit.test("Module initializes correctly", function (assert) {
    var myModule = require("ext.myextension.module");

    // Test initialization
    myModule.init();

    assert.true(myModule.isInitialized(), "Module reports initialized state");
  });

  /**
   * Test core functionality.
   */
  QUnit.test("Core function produces expected output", function (assert) {
    var myModule = require("ext.myextension.module");

    var result = myModule.doSomething("input");

    assert.strictEqual(
      result,
      "expected-output",
      "Function returns correct result",
    );
  });

  /**
   * Test function with multiple parameters.
   */
  QUnit.test("Function handles multiple parameters", function (assert) {
    var myModule = require("ext.myextension.module");

    var result = myModule.processData("value1", "value2", { option: true });

    assert.deepEqual(
      result,
      {
        first: "value1",
        second: "value2",
        processed: true,
      },
      "Function processes parameters correctly",
    );
  });

  /**
   * Test error handling.
   */
  QUnit.test("Function handles errors gracefully", function (assert) {
    var myModule = require("ext.myextension.module");

    assert.throws(
      function () {
        myModule.doSomething(null);
      },
      /Invalid input/,
      "Throws error for invalid input",
    );
  });

  /**
   * Test configuration integration.
   */
  QUnit.test("Module reads configuration correctly", function (assert) {
    var myModule = require("ext.myextension.module");

    var configValue = myModule.getConfig("MyExtensionSetting");

    assert.strictEqual(
      configValue,
      "test-value",
      "Reads config from mw.config",
    );
  });

  /**
   * Test DOM manipulation (if applicable).
   */
  QUnit.test("UI elements are created correctly", function (assert) {
    var myModule = require("ext.myextension.module");
    var $fixture = $("#qunit-fixture");

    myModule.createUI($fixture);

    assert.strictEqual(
      $fixture.find(".myextension-widget").length,
      1,
      "Widget element created",
    );
    assert.strictEqual(
      $fixture.find(".myextension-widget").text(),
      "Expected text",
      "Widget has correct content",
    );
  });

  /**
   * Test asynchronous operations.
   */
  QUnit.test("Async function resolves correctly", function (assert) {
    var myModule = require("ext.myextension.module");
    var done = assert.async();

    myModule.fetchData("item-123").then(function (data) {
      assert.strictEqual(data.id, "item-123", "Data has correct ID");
      assert.ok(data.name, "Data has name property");
      done();
    });
  });
});
