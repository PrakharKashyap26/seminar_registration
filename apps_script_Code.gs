function doPost(e) {
  const data = JSON.parse(e.postData.contents);

  const row = [
    data.name || "",
    data.email || "",
    data.usn || "",
    data.department || "",
    data.year || "",
    data.gender || "",
    Array.isArray(data.interests) ? data.interests.join(", ") : ""
  ].map(function (value) {
    // Stop form input such as "=1+1" from running as a formula.
    return /^[=+\-@]/.test(value) ? "'" + value : value;
  });

  SpreadsheetApp.getActiveSpreadsheet().getActiveSheet().appendRow([new Date()].concat(row));

  return ContentService
    .createTextOutput(JSON.stringify({ ok: true }))
    .setMimeType(ContentService.MimeType.JSON);
}
