# CRM Setup Instructions

Your CRM is ready! Follow these steps to get it running on Google Sheets:

## 1. Upload to Google Drive
1.  Locate the `CRM_Sheet.xlsx` file in this folder.
2.  Upload it to your Google Drive.
3.  Double-click to open it. It will open in Google Sheets compatibility mode.
4.  (Optional) Go to **File > Save as Google Sheets** for full compatibility.

## 2. Add Automation (Daily Reminders)
1.  In your new Google Sheet, go to **Extensions > Apps Script**.
2.  Delete any code in the `Code.gs` file.
3.  Copy the entire content of `google_apps_script.js` (from this folder) and paste it into the script editor.
4.  **Important**: Change `const TO_EMAIL = "YOUR_EMAIL_HERE";` to your actual email address on line 2.
5.  Click the **Save** icon (floppy disk).
6.  Select `createDailyTrigger` from the dropdown menu (next to Debug/Run buttons).
7.  Click **Run**.
8.  You will be asked to review permissions. Allow them.

**Done!** Your simple, powerful CRM is now active.
