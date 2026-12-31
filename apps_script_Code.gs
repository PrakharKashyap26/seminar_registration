function doPost(e) {
  const data = JSON.parse(e.postData.contents);

  SpreadsheetApp.getActiveSpreadsheet().getActiveSheet().appendRow([
    new Date(),
    data.name || "",
    data.email || "",
    data.usn || "",
    data.department || "",
    data.year || "",
    data.gender || "",
    Array.isArray(data.interests) ? data.interests.join(", ") : ""
  ]);

  return ContentService
    .createTextOutput(JSON.stringify({ ok: true }))
    .setMimeType(ContentService.MimeType.JSON);
}
