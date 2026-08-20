# Elsa Energy Workspace Rules & Memory

## EMS Budget Calculator Pricing Configuration Status

As of June 2026, the calculations for the EMS Budget Calculator on `elsaenergy.pk/calculator` have been calibrated based on the inputs provided by the client (Elsa Energy), with specific sections deliberately omitted/simplified because the client did not provide the inputs:

### Current Calibration Status:
* **Section 1: Residential Packages (Under 6 Marla)** -> **COMPLETED**
  * Basic Package: Rs. 50,000 (50K)
  * Standard Package: Rs. 70,000 (70K)
  * Premium Package: Rs. 100,000 (100K)
* **Section 2: Residential Room Rates (6 Marla and Above)** -> **COMPLETED**
  * Bedroom: Rs. 3,500
  * Bathroom: Rs. 1,000
  * Kitchen: Rs. 1,000
  * Drawing Room: Rs. 2,000
  * Laundry Room: Rs. 2,000
* **Section 3: Large Property Base System Costs** -> **PENDING / IGNORED**
  * The client has NOT provided the base costs for 7-10 Marla, 12-14 Marla, 1-2 Kanal, or 5 Kanal.
  * Currently, these base rates are not factored into the calculator code (or treated as Rs. 0).
* **Section 4: Commercial Automation Rates** -> **PENDING / IGNORED**
  * The client has NOT provided predefined rates for 1,200 / 1,800 / 2,200 / 3,000 Sq.ft commercial properties, or a custom rate per Sq.ft.
  * Currently, commercial calculations remain at their initial placeholders/simple logic.
* **Section 5: Upgrades & Installation Add-ons** -> **COMPLETED**
  * Smart Geyser Control: Rs. 3,500 per geyser
  * Water Pump Automation Switch: Rs. 2,000 flat
  * Standard Installation & Setup: Rs. 50,000 flat (50K)

---

## Instructions for Future Implementation:
If the user provides the remaining data for **Section 3 (Large Property Base Costs)** or **Section 4 (Commercial Rates)**:
1. Update the database seed values or configuration tables holding these rates.
2. Update the calculation logic in `public/frontend/calscript.js` (under `calculateEstimate` / `calculateRoomEstimate`) to include:
   * Adding the Section 3 base cost depending on the selected property size category.
   * Applying the commercial Sq.ft rates based on Section 4 values.
3. Verify that the cost displays update dynamically on the frontend.
