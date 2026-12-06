/*
 * 20206-12-05
 * Tool to import weight data from an Excel spreadsheet.
 */
/*
 * Need to 
 * 1. create backup of current DB for writing and testing this script.
 * 2. import php spreadsheet package or another tool from composer?
 * steps:
 * 1. Loop through each row in spreadsheet
 * 2. Check if date in spreadsheet is NOT in DB.
 * 3. Insert date and weight into DB.
 *      a. Use default time of 11:00pm
 *      b. some cells have 2 weights for morning and night. use 8:00AM for morning weight.
 */
