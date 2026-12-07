# TYPO3 Extension :: cy_newsletter

This extension monitors whether new news items have been created (extension "News") and sends an email with the beginning of the news to the frontend users who want it. Each frontend user chooses in a small plugin whether to get no newsletter, only the important news, or all news.

## Change log

> Not every version listed here has been released. Especially during larger restructurings, intermediate steps are listed as versions of their own, so that it stays clear how the finally released state was reached.

* 4.4.3 :: DOC : README: all steps of the update from version 3 are in one section now.
* 4.4.2 :: DOC : README: how to run the upgrade wizard of the scheduler tasks again ("Mark undone"), if it is not offered.
* 4.4.1 :: UPD : New scheduler tasks are pre-filled with 300 characters (before: 150) and the link text "Weiterlesen..." (before: "Read more..."). Existing tasks keep their values.
* 4.4.0 :: UPD : The task selects the folders and the page of the news detail view in the page tree (no more page IDs to type). The group of the task type has a title in the list of task types. The package `typo3/cms-backend` is not required anymore. The columns of the four page fields in `tx_scheduler_task` are text columns now (run the database analyzer once).
* 4.3.3 :: MTN : All files of the extension have the same license header (`LICENSE.txt` is the name of the license file now). DOC : The README is restructured (requirements, limitations, installation, configuration of the scheduler task, mail templates, plugin, known issues) and describes who receives a newsletter and what the first run of the task does.
* 4.3.2 :: FIX : Texts and translations: typos (e.g. "newletter", a stray text behind the plugin name), English and German texts of the mail were different, clearer names of the task fields (the labels in the scheduler task, see README), the plugin and frontend texts use neutral wording for persons, the newsletter log table has a German title. The texts of the old field validation of the task (unused since 4.1.0) and other unused keys are removed. MTN : All language files have the same format (XLIFF 1.2, no date attribute, `product-name` set, `state="translated"`).
* 4.3.1 :: MTN : All metadata of the extension is in the `composer.json` now (title and description, version, requirements); the `ext_emconf.php` is removed (not needed for TYPO3 14 in classic mode, too). The package `typo3/cms-backend` is required explicitly.
* 4.3.0 :: UPD : **Breaking change:** The extension provides a site set `cylancer/cy-newsletter` instead of the static template "Newsletter". **What to do:** Add the set to your site (Site Management > Sites > Edit > Sets) and remove the static template "Newsletter" from the template record. The old constants (`plugin.tx_cynewsletter_usersettings.view.*`, `persistence.storagePid`) never had an effect and are removed; paths of own templates are now site settings (`cyNewsletter.view.templateRootPath`, `partialRootPath`, `layoutRootPath`). The TypoScript is no longer loaded globally: without the set, the plugin uses the default paths of the extension.
* 4.2.3 :: FIX : The HTML newsletter mail shortens the news text like the text mail: tags are removed first, then the text is cut and "..." is appended (before, the cut could be inside an HTML tag).
* 4.2.2 :: FIX : The newsletter mail greets the user by name again (the template read `currentUser`, the task sets `user`). The "read more" link of the HTML mail points to the configured detail page (it was fixed to page 99). The settings form has a working label (`for`/`id`), the unused jQuery script and the never-set `existsErrors` are removed, the label of the field is marked red on errors by a CSS class. MTN : Removed the broken XHTML wrapper from the templates and the mail partial path to a folder that does not exist.
* 4.2.1 :: FIX : The frontend user field "newsletter_setting" has its own label (it showed the text of the tab). The title of the newsletter log table is translated (the language key was wrong). CLN : The TCA of the newsletter log table no longer contains the unused workspace versioning, the translation fields and `searchFields` (not evaluated anymore in TYPO3 14). The database columns of these fields stay until you delete them in the database analyzer.
* 4.2.0 :: UPD : The settings of the scheduler task "Send a newsletter" have their own tab "Newsletter".
* 4.1.0 :: UPD : **Breaking change:** The scheduler task "Send a newsletter" is a native TYPO3 14 task now (registered by TCA, the fields are normal form fields, the deprecated `AdditionalFieldProvider` is removed). The settings are stored in own columns of `tx_scheduler_task` (`tx_cynewsletter_*`): run the database analyzer, then the TYPO3 upgrade wizard "Migrate the contents of the tx_scheduler_task database table into a more structured form" (`schedulerDatabaseStorageMigration`) and check the task. The site identifier is a selection list now, the page of the news detail view must exist. The newsletter mails are created by the `TemplatedEmailFactory`.
* 4.0.2 :: FIX : The namespace of the `FrontendUserService` was misspelled (`CyNewsLetter`), the plugin failed with a fatal error. `getCurrentUserUid()` returns `null` instead of `false` if nobody is logged in (**API change** for own code). Constructor injection instead of `makeInstance()`, the plugin forwards directly to the show action after saving.
* 4.0.1 :: FIX : The plugin registration uses the TYPO3 14.3 signature of `addPlugin()` (the old call with `'CType'` was read as a FlexForm definition).
* 4.0.0 :: UPD : **Breaking change:** Requires TYPO3 14.3 and news 14.x (TYPO3 13.4 is no longer supported). Updates are only supported from 3.2.1. The extension key in the `composer.json` is now `cy_newsletter` (it was `cynewsletter` and did not match the folder name). The obsolete `ext_tables.php` is removed.

<details>
<summary>Older versions (before 4.0.0)</summary>

* 3.2.1 :: FIX : The mail template paths use numeric keys. With text keys, mails created by the TemplatedEmailFactory failed (TypeError) on sites with own e-mail paths, which includes sites using the set `typo3/email`.
* 3.2.0 :: UPD : Upgrade test with news 14.0.x
* 3.1.1 :: CLN : Cleaning fe users integration
* 3.1.0 :: UPD : Update this README.md
* 3.0.3 :: FIX : Frontend plugin throws an exception
* 3.0.2 :: FIX : Add missing translation texts
* 3.0.1 :: UPD : Update (clean) the TCA configuration
* 3.0.0 :: UPD : to TYPO3 13.4.x
* 2.0.2 :: FIX : The user flag “disable” was evaluated incorrectly. / The ununsed attribute t3ver_label generates exceptions.
* 2.0.1 :: FIX Disabled user does not receive a newsletter.
* 2.0.0 :: UPD to TYPO3 12.4.x
* 1.1.1 :: Fix the news url.
* 1.1.0 :: Fix the plugin configuration / registry.
* 1.0.6 :: Fix translation texts in the mail...
* 1.0.5 :: Allows the news extension 10.0.x
* 1.0.4 :: Add a space on the top of the save button / Removes unused files
* 1.0.3 :: Add typo script auto load
* 1.0.2 :: Fix the plugin descriptiom
* 1.0.1 :: Fix the broken log record icon / add a usertools migration wizzard
* 1.0.0 :: Initial

</details>

## Requirements

* TYPO3 14.3
* PHP 8.2 or newer
* The extension "News" (`georgringer/news`) in version 14
* The system extension "Scheduler" (for the background job)
* A working e-mail configuration of TYPO3 (the newsletters are sent like all other TYPO3 e-mails)
* Frontend users with an e-mail address, stored in one folder

## Limitations

* The extension depends on the extension "News".
* The plugin for the newsletter settings only makes sense on a page that is exclusively accessible to logged-in frontend users.
* A news item is sent once: after the mail run, it is recorded in the newsletter log. It is sent at the earliest one hour after its date, and only if it is not archived.
* Frontend users are only found in the folder you set in the task (one folder per task).

## Installation

1. Install the extension (Composer package `cylancer/cy_newsletter`, or copy it into `typo3conf/ext/cy_newsletter` in classic mode) and activate it.
2. Run the database analyzer (Admin Tools > Maintenance > Analyze Database Structure). The extension adds the column `newsletter_setting` to the frontend users, the table for the newsletter log and the columns `tx_cynewsletter_*` of the scheduler task.
3. Flush all caches.
4. Activate the site set (next chapter).

### Activate the site set

Add the site set "Newsletter" (`cylancer/cy-newsletter`) to your site: Site Management > Sites > Edit the site > Sets. A static template is no longer needed (and must be removed from the template record, if you used earlier versions).

Own templates for the plugin: Site Management > Sites > Settings > "Newsletter" (optional paths to own templates, partials and layouts).

### Update from version 3

Updates are only supported from version 3.2.1. TYPO3 14.3 and news 14.x are required.

1. Update the extension and flush all caches.
2. Run the database analyzer (Admin Tools > Maintenance > Analyze Database Structure).
3. Add the site set `cylancer/cy-newsletter` to your site (see above) and remove the static template "Newsletter" from the template record. If you used own templates, enter their paths in the site settings of the set.
4. Run the upgrade wizard "Migrate the contents of the tx_scheduler_task database table into a more structured form" (`schedulerDatabaseStorageMigration`, Admin Tools > Upgrade > Upgrade Wizard). It takes over the settings of your existing task.

   **The wizard is not offered?** It may already be marked as done, for example because it was run during the TYPO3 update before this version of the extension was installed. Revive it with "Mark undone" in the list of the wizards marked as done and run it again.
5. Open the task "Send a newsletter" in the scheduler, check all fields of the tab "Newsletter" and save it.

## Configuration

### Background job for sending the newsletters

The newsletters are sent by a task of the TYPO3 scheduler. **Note:** Please note the limitations of your hosting provider (for example the number of e-mails per hour).

Create the task in the module "Scheduler": Add task > type "Send a newsletter" (group "cy_newsletter"). Set a frequency, for example every 15 minutes. The settings of the extension are on the tab "Newsletter":

* **News folder** : Select the folder (in the page tree) where the news items are created and monitored.
* **Folder with the frontend user accounts** : Select the folder where the frontend users are stored.
* **Folder for the newsletter log** : Create a folder to record which news items have already been sent as newsletters and select it here.
* **Page of the news detail view** : Select the page with the news detail view.
* **Maximum number of characters of the news text in the email** : How many characters should be quoted from the news in the newsletter email at most?
* **Subject prefix** : Optional text in front of the news title in the subject.
* **Sender name** : What name should the sender of the newsletter have?
* **Site (used for the links in the email)** : Select the site. The site identifier is shown in the site configuration:
  ![Site configuration...](Documentation/images/screenshot.siteIdentifier.png)
* **Text of the "Read more" link in the email** : Here you can specify an alternative text for "Read more"...

**The first run** only records all existing news items in the newsletter log. No e-mail is sent. From the second run on, only news items that are new are sent.

**Who receives a newsletter:** frontend users in the configured folder who have an e-mail address, who are not disabled and whose setting is "All news". For news with the flag "Top news" also the users with the setting "Only important news" receive it.

**Update from version 3:** see [Update from version 3](#update-from-version-3).

### Own mail templates

The e-mail is created from the templates `NewsRememberEmail.html` (HTML) and `NewsRememberEmail.txt` (text) in `Resources/Private/Templates/NewsRememberEmail/`. To change them, add your own template folder to the e-mail template paths of TYPO3 (for example in the site settings of the set `typo3/email`). Folders with higher numbers take precedence.

### Newsletter settings of a frontend user in the backend

In the backend, you can check which setting a frontend user has chosen (tab "Newsletter settings" of the frontend user). Changing it there is not allowed and not intended.

![Newsletter settings...](Documentation/images/screenshot.feUser.newsletterSetting.png)

## Add the plugin to your website

| Plugin | Purpose |
|--------|---------|
| Newsletter settings | Frontend users change their own newsletter setting |

Create a content element of the type "Newsletter settings" (group "Simple news newsletter package") on a page that only logged-in users can see. The plugin has no settings of its own.

![Frontend plugin...](Documentation/images/screenshot.feplugin.contentElement.newsletterSetting.png)

## Using

This is how the plugin looks in the frontend:

![Newsletter settings...](Documentation/images/screenshot.feplugin.newsletterSetting.png)

The user has three options (new users start with "Only important news"):

* Disabled
* Only important news
* All news

## Known issues

* If an e-mail cannot be sent, the task stops with an error. Users who were handled before in the same run receive the newsletter again in the next run, because the news item is recorded in the newsletter log only after all users were handled.
