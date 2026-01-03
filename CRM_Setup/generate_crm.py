
import openpyxl
from openpyxl.worksheet.datavalidation import DataValidation
from openpyxl.styles import PatternFill, Font
from openpyxl.formatting.rule import FormulaRule

def create_crm():
    wb = openpyxl.Workbook()

    # --- Tab 1: CRM_Leads ---
    ws_leads = wb.active
    ws_leads.title = "CRM_Leads"

    headers_leads = [
        "Lead_ID", "Business_Type", "Business_Name", "Contact_Person", "Phone_Number", "WhatsApp_Number",
        "Email", "City", "Area", "Source", "First_Contact_Date", "Contact_Mode", "Followup_1_Date",
        "Followup_2_Date", "Current_Status", "Interested_Level", "Quoted_Price", "Expected_Close_Date",
        "Final_Status", "Notes", "Last_Updated", "Days_Since_First", "Next_Action", "Due_Today"
    ]
    ws_leads.append(headers_leads)

    # Data Validation
    dv_business_type = DataValidation(type="list", formula1='"Coaching, Doctor, Salon, Society, Lab"', allow_blank=True)
    ws_leads.add_data_validation(dv_business_type)
    dv_business_type.add("B2:B500")

    dv_contact_mode = DataValidation(type="list", formula1='"WhatsApp, Email, Call, Walk-in, Referral"', allow_blank=True)
    ws_leads.add_data_validation(dv_contact_mode)
    dv_contact_mode.add("L2:L500")

    dv_current_status = DataValidation(type="list", formula1='"No Reply, Replied, Interested, Not Now, Demo Requested, Converted"', allow_blank=True)
    ws_leads.add_data_validation(dv_current_status)
    dv_current_status.add("O2:O500")

    dv_interested_level = DataValidation(type="list", formula1='"Low, Medium, High"', allow_blank=True)
    ws_leads.add_data_validation(dv_interested_level)
    dv_interested_level.add("P2:P500")

    dv_final_status = DataValidation(type="list", formula1='"Open, Won, Lost"', allow_blank=True)
    ws_leads.add_data_validation(dv_final_status)
    dv_final_status.add("S2:S500")

    # Formulas in Row 2 (and copy down logic conceptually, but here we just populate row 2 as template)
    # Actually, user asked to copy down for ~500 rows. Let's pre-fill formulas for 500 rows to make it ready-to-use.
    
    for row in range(2, 502):
        # A: Lead_ID =IF(B2="","",ROW()-1)
        ws_leads[f'A{row}'] = f'=IF(B{row}="","",ROW()-1)'
        
        # V: Days_Since_First =IF(K2="","",TODAY()-K2)
        ws_leads[f'V{row}'] = f'=IF(K{row}="","",TODAY()-K{row})'
        
        # W: Next_Action
        # =IF(S2="Won","✅ Won", IF(S2="Lost","❌ Lost", IF(O2="Interested","📞 Call + Offer demo", IF(O2="No Reply","🔁 Follow-up", "📝 Review"))))
        # Note: logic slightly adjusted for Excel/Sheets string escaping if needed, but standard should work.
        ws_leads[f'W{row}'] = f'=IF(S{row}="Won","✅ Won", IF(S{row}="Lost","❌ Lost", IF(O{row}="Interested","📞 Call + Offer demo", IF(O{row}="No Reply","🔁 Follow-up", "📝 Review"))))'

        # X: Due_Today
        # =IF(S2<>"Open","", IF(OR(M2=TODAY(),N2=TODAY()),"DUE TODAY",""))
        ws_leads[f'X{row}'] = f'=IF(S{row}<>"Open","", IF(OR(M{row}=TODAY(),N{row}=TODAY()),"DUE TODAY",""))'

    # Conditional Formatting
    # Highlight rows where Due_Today = "DUE TODAY" (red/orange)
    # openpyxl conditional formatting requires defining the area and the rule.
    # Formula needs to be valid for the top-left cell of the range.
    
    fill_red = PatternFill(start_color="FFCCCC", end_color="FFCCCC", fill_type="solid")
    fill_green = PatternFill(start_color="CCFFCC", end_color="CCFFCC", fill_type="solid")
    fill_light_green = PatternFill(start_color="E6FFE6", end_color="E6FFE6", fill_type="solid") # Slightly lighter for 'Interested'

    # Range A2:X500
    range_string = "A2:X500"

    # Rule 1: Due Today: =$X2="DUE TODAY"
    ws_leads.conditional_formatting.add(range_string, FormulaRule(formula=['$X2="DUE TODAY"'], stopIfTrue=False, fill=fill_red))

    # Rule 2: Won: =$S2="Won"
    ws_leads.conditional_formatting.add(range_string, FormulaRule(formula=['$S2="Won"'], stopIfTrue=False, fill=fill_green))

    # Rule 3: Interested: =$O2="Interested"
    ws_leads.conditional_formatting.add(range_string, FormulaRule(formula=['$O2="Interested"'], stopIfTrue=False, fill=fill_light_green))

    # --- Tab 2: Daily_Activity_Log ---
    ws_daily = wb.create_sheet(title="Daily_Activity_Log")
    headers_daily = ["Date", "WhatsApp_Sent", "Emails_Sent", "Calls_Made", "Walkins", "Responses_Received", "Notes"]
    ws_daily.append(headers_daily)

    # --- Tab 3: Won_Customers ---
    ws_won = wb.create_sheet(title="Won_Customers")
    headers_won = ["Customer_Name", "Business_Type", "City", "App_Name", "Setup_Amount", "Recurring_Amount", "Start_Date", "Notes"]
    ws_won.append(headers_won)

    # Save
    wb.save('CRM_Sheet.xlsx')
    print("CRM_Sheet.xlsx created successfully.")

if __name__ == "__main__":
    create_crm()
