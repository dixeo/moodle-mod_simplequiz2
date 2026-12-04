@mod @mod_simplequiz2 @javascript
Feature: Simple quiz web service calls survive a lost connection
  In order to keep answering through short network losses
  As a user
  I need simple quiz web service failures to be classified and retried safely

  Scenario: The simple quiz network module classifies failures and never resends a call
    Given I log in as "admin"
    When I am on fixture page "/mod/simplequiz2/tests/behat/fixtures/network_testpage.php"
    And I wait until "DONE" "text" exists
    Then I should see "PASS a"
    And I should see "PASS b"
    And I should see "PASS c"
    And I should see "PASS d"
    And I should see "PASS e"
    And I should see "PASS f"
    And I should see "PASS g"
    And I should see "PASS h"
    And I should see "PASS i"
    And I should see "PASS j"
    And I should see "PASS k"
    And I should see "PASS l"
    And I should see "PASS m"
    And I should see "PASS n"
    And I should see "PASS o"
    And I should see "PASS p"
    And I should see "PASS q"
    And I should see "PASS r"
    And I should not see "FAIL"

  Scenario: A server error opens the core alert dialog
    Given I log in as "admin"
    And I am on fixture page "/mod/simplequiz2/tests/behat/fixtures/network_testpage.php"
    And I wait until "DONE" "text" exists
    When I click on "Trigger server error" "button"
    Then I should see "Error" in the ".modal-title" "css_element"
    And I should see "Sorry, but you do not currently have permissions to do that (Generate new modules using AI (page, label, quiz, glossary))." in the ".modal-body" "css_element"
    And I should not see "nopermissions" in the ".modal-body" "css_element"
    And I click on "OK" "button" in the "Error" "dialogue"
    And "Error" "dialogue" should not exist
    And I click on "Trigger server error" "button"
    And "Error" "dialogue" should exist
    And I press the escape key
    And "Error" "dialogue" should not exist
    And I click on "Trigger server error" "button"
    And I click on "Close" "button" in the "Error" "dialogue"
    And "Error" "dialogue" should not exist
    And I click on "Trigger client error" "button"
    And I should see "Something went wrong. Please try again or contact your administrator." in the ".modal-body" "css_element"
