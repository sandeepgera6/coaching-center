function sendDailyFollowupReminder() {
  const TO_EMAIL = "YOUR_EMAIL_HERE"; // <-- replace
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  const sheet = ss.getSheetByName("CRM_Leads");
  const data = sheet.getDataRange().getValues();

  // Find column indexes by header names (safe even if you reorder)
  const headers = data[0];
  const col = (name) => headers.indexOf(name);

  const idxBusiness = col("Business_Name");
  const idxPerson = col("Contact_Person");
  const idxType = col("Business_Type");
  const idxCity = col("City");
  const idxArea = col("Area");
  const idxPhone = col("Phone_Number");
  const idxWA = col("WhatsApp_Number");
  const idxEmail = col("Email");
  const idxFU1 = col("Followup_1_Date");
  const idxFU2 = col("Followup_2_Date");
  const idxStatus = col("Current_Status");
  const idxFinal = col("Final_Status");
  const idxNotes = col("Notes");

  const today = new Date();
  today.setHours(0,0,0,0);

  let due = [];

  for (let i = 1; i < data.length; i++) {
    const row = data[i];
    if (!row[idxFinal] || row[idxFinal].toString().toLowerCase() !== "open") continue;

    const fu1 = row[idxFU1] instanceof Date ? new Date(row[idxFU1]) : null;
    const fu2 = row[idxFU2] instanceof Date ? new Date(row[idxFU2]) : null;
    if (fu1) fu1.setHours(0,0,0,0);
    if (fu2) fu2.setHours(0,0,0,0);

    const isDue = (fu1 && fu1.getTime() === today.getTime()) || (fu2 && fu2.getTime() === today.getTime());
    if (!isDue) continue;

    due.push({
      business: row[idxBusiness] || "",
      person: row[idxPerson] || "",
      type: row[idxType] || "",
      city: row[idxCity] || "",
      area: row[idxArea] || "",
      phone: row[idxPhone] || "",
      wa: row[idxWA] || "",
      email: row[idxEmail] || "",
      status: row[idxStatus] || "",
      notes: row[idxNotes] || ""
    });
  }

  if (due.length === 0) return;

  let body = "Leads due for follow-up today:\n\n";
  due.forEach((d, n) => {
    body += `${n+1}. ${d.business} (${d.type}) - ${d.city} ${d.area}\n`;
    body += `   Contact: ${d.person}\n`;
    body += `   Phone: ${d.phone} | WhatsApp: ${d.wa} | Email: ${d.email}\n`;
    body += `   Status: ${d.status}\n`;
    body += `   Notes: ${d.notes}\n\n`;
  });

  MailApp.sendEmail({
    to: TO_EMAIL,
    subject: `CRM Follow-ups Due Today (${Utilities.formatDate(new Date(), Session.getScriptTimeZone(), "dd-MMM-yyyy")})`,
    body: body
  });
}

function createDailyTrigger() {
  // Runs daily at 9:00 AM in your timezone
  ScriptApp.newTrigger("sendDailyFollowupReminder")
    .timeBased()
    .everyDays(1)
    .atHour(9)
    .create();
}
