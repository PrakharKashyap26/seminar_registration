# Google Sheets setup

1. Create a Google Sheet and set row 1 to these headers:

`Timestamp | Name | Email | USN | Department | Year | Gender | Interests`

2. In the Sheet, open **Extensions -> Apps Script**.
3. Replace the editor contents with `apps_script_Code.gs`.
4. Deploy the Apps Script as:
   - **Web app**
   - **Execute as: Me**
   - **Who has access: Anyone**
5. Copy the deployed Web App URL.
6. In `script.js`, replace `PASTE_YOUR_APPS_SCRIPT_WEB_APP_URL` with the deployed Web App URL.
