---
title: "Choose a URL activity"
summary: "Fill in the link of a Smart URL from a URL activity of the course, without copying its address."
order: 10
---

**Who:** a teacher who can add a Smart URL to the course and change its link. **Before you start:** an administrator has installed the extension, and the course has URL activities.

## Choose the resource

1. Open the course, turn **Edit mode** on, select **Add content** in a section and then **Activity or resource**.
2. Choose **Smart URL** and select **Add**.
3. Under **Link**, select **Choose a resource...** (1).

![The General section of a new Smart URL with the Choose a resource button (1) under the Link field](asset:en/choose-button.png)

4. Keep the catalogue **Course links** (1).
5. To narrow a long list, type in **Search resources** (2). It looks in the names, the addresses and the descriptions.
6. Select the URL activity (3).

![The Choose a resource dialog with the Course links catalogue (1), the search (2) and the activity Town archive (3)](asset:en/resource-dialog.png)

## Result

Smart URL puts the address of the activity in **Link** (2) and, when **Title** (1) is empty, its name. Both can still be changed. Finish the form and save.

![A new Smart URL with the Title (1) and the Link (2) filled in from the chosen URL activity](asset:en/link-filled.png)

The choice is a copy. The Smart URL keeps its own link: changing or deleting the URL activity afterwards does not change it. Only the address is taken: the URL variables, the display options and the description stay with the URL activity.

## What the list shows

- The URL activities of the course that you can open. An activity that is hidden from students is listed for the teachers who can see hidden activities.
- The activities in the order of their names. Two activities with the same address are listed once.
- Only addresses that are valid web addresses. Long descriptions are shortened.

The rest of the form is described in [Add or change a Smart URL](https://docs.didactika.org/en/plugins/mod-smarturl/guides/add-a-smart-url/), and the dialog in [Choose a resource](https://docs.didactika.org/en/plugins/mod-smarturl/guides/choose-a-resource/).

## Turn the catalogue off

A site administrator can take the catalogue away for everyone.

1. Go to **Site administration > Plugins > Activity modules > Smart URL > Extensions**.
2. Turn off the switch (1) of **Course links**.

![The Smart URL extensions page with the switch of Course links (1)](asset:en/extensions.png)

Expected result: with no other catalogue enabled, the **Choose a resource...** button is no longer in the form.
