@mod @mod_smarturl @smarturlsource_courseurls @javascript
Feature: Choose a URL activity of the course for a Smart URL
  In order to reuse the links a course already has
  As a teacher
  I open the catalogues from the form of a Smart URL and choose a URL activity of the course instead of writing its link

  Background:
    Given the following "courses" exist:
      | fullname         | shortname |
      | Catalogue course | CATALOGUE |
    And the following "activities" exist:
      | activity | course    | name         | externalurl                         | intro                  |
      | url      | CATALOGUE | Reading list | https://library.example.org/reading | The books of the term. |
      | url      | CATALOGUE | Course guide | https://example.org/guide.pdf       |                        |

  Scenario: The dialog shows the resources of the catalogue, and choosing one fills the link and the empty title
    Given I log in as "admin"
    When I add a smarturl activity to course "Catalogue course" section "1"
    And I click on "Choose a resource..." "button"
    Then I should see "Course links" in the "Choose a resource" "dialogue"
    And I should see "https://library.example.org/reading" in the "Choose a resource" "dialogue"
    And I should see "The books of the term." in the "Choose a resource" "dialogue"
    When I click on "//button[@data-region='catalogue-resource'][contains(., 'Reading list')]" "xpath_element"
    Then I wait until "Choose a resource" "dialogue" does not exist
    And the field "Link" matches value "https://library.example.org/reading"
    And the field "Title" matches value "Reading list"

  Scenario: The search narrows the resources, and a title already written is kept
    Given I log in as "admin"
    When I add a smarturl activity to course "Catalogue course" section "1"
    And I set the field "Title" to "Week 1 guide"
    And I click on "Choose a resource..." "button"
    And I set the field "Search resources" to "guide"
    Then I should see "Course guide" in the "Choose a resource" "dialogue"
    And I should not see "Reading list" in the "Choose a resource" "dialogue"
    When I set the field "Search resources" to "nothing like this"
    Then I should see "No resource matches the search." in the "Choose a resource" "dialogue"
    When I set the field "Search resources" to ""
    And I click on "//button[@data-region='catalogue-resource'][contains(., 'Course guide')]" "xpath_element"
    Then the field "Link" matches value "https://example.org/guide.pdf"
    And the field "Title" matches value "Week 1 guide"

  Scenario: A course without URL activities shows the catalogue empty
    Given the following "courses" exist:
      | fullname     | shortname |
      | Empty course | EMPTY     |
    And I log in as "admin"
    When I add a smarturl activity to course "Empty course" section "1"
    And I click on "Choose a resource..." "button"
    Then I should see "This catalogue has no resources for this course." in the "Choose a resource" "dialogue"

  Scenario: Without an enabled catalogue the form offers no button
    Given the following config values are set as admin:
      | config   | value | plugin                    |
      | disabled | 1     | smarturlsource_courseurls |
    And I log in as "admin"
    When I add a smarturl activity to course "Catalogue course" section "1"
    Then "Choose a resource..." "button" should not exist
