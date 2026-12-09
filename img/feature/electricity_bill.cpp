#include <iostream>
using namespace std;

const int MAX_APPLIANCES = 50;
const int NAME_SIZE = 40;

// Parallel one-dimensional arrays: the same index identifies one appliance.
// Each name occupies 40 consecutive positions in this ONE-dimensional array.
char applianceNames[MAX_APPLIANCES * NAME_SIZE];
int nameLengths[MAX_APPLIANCES];
double powerWatts[MAX_APPLIANCES];
int quantities[MAX_APPLIANCES];
double dailyHours[MAX_APPLIANCES];
int monthlyDays[MAX_APPLIANCES];
int applianceCount = 0;

double electricityRate = 0;
double monthlyBudget = 0;
bool rateEntered = false;
bool budgetEntered = false;
bool inputEnded = false;

// Console input helper. Rejects text, trailing junk and out-of-range values.
double readNumber(double minimum, double maximum, bool wholeNumber)
{
    double value = 0;
    bool valid = false;
    char character;
    while (!valid && !inputEnded)
    {
        bool numeric = true;
        bool extraText = false;
        if (!(cin >> value))
        {
            if (cin.eof())
            {
                inputEnded = true;
                return minimum;
            }
            cin.clear(); // Allow reading again after invalid numeric input.
            numeric = false;
        }
        // Consume the rest of the line; accept only trailing whitespace.
        while (cin.get(character))
        {
            if (character == '\n') break;
            if (character != ' ' && character != '\t' && character != '\r')
                extraText = true;
        }
        if (cin.eof()) inputEnded = true;
        valid = numeric && !extraText && value >= minimum && value <= maximum;
        if (valid && wholeNumber)
        {
            // Whole-number fields are limited to at most 50, so this is safe.
            int integerValue = value;
            if (value != integerValue) valid = false;
        }
        if (!valid && !inputEnded)
        {
            cout << "Invalid input. Enter ";
            if (wholeNumber) cout << "a whole number ";
            else cout << "a number ";
            cout << "from " << minimum << " to " << maximum << ": ";
        }
    }
    return value;
}

// Read a complete name, including spaces, without string or a 2D array.
void readApplianceName(int index)
{
    bool valid = false;
    while (!valid && !inputEnded)
    {
        cout << "Appliance name (1-40 characters): ";
        int length = 0;
        bool hasText = false;
        bool tooLong = false;
        char character;
        while (cin.get(character))
        {
            if (character == '\n') break;
            if (character == '\r') continue;
            if (length < NAME_SIZE)
            {
                applianceNames[index * NAME_SIZE + length] = character;
                length++;
            }
            else tooLong = true;
            if (character != ' ' && character != '\t') hasText = true;
        }
        if (cin.eof()) inputEnded = true;
        valid = hasText && !tooLong;
        if (valid) nameLengths[index] = length;
        else if (!inputEnded) cout << "Invalid name. Use 1-40 characters, not only spaces.\n";
    }
}

void displayApplianceName(int index)
{
    for (int letter = 0; letter < nameLengths[index]; letter++)
        cout << applianceNames[index * NAME_SIZE + letter];
}

// Reusable calculation functions: no console input/output and no arrays.
double calculateDailyConsumption(double watts, int quantity, double hours)
{
    return watts * quantity * hours / 1000.0;
}

double calculateMonthlyConsumption(double dailyUnits, int days)
{
    return dailyUnits * days;
}

double calculateCost(double units, double rate)
{
    return units * rate;
}

// Round non-negative money to cents using only arithmetic and basic types.
double roundMoney(double amount)
{
    long long cents = amount * 100.0 + 0.5;
    return cents / 100.0;
}

// Return -1 for below, 0 for equal, and 1 for above, after cent rounding.
int compareBudget(double bill, double budget)
{
    bill = roundMoney(bill);
    budget = roundMoney(budget);
    if (bill < budget) return -1;
    else if (bill > budget) return 1;
    else return 0;
}

double calculateBudgetDifference(double bill, double budget)
{
    double difference = roundMoney(bill) - roundMoney(budget);
    if (difference < 0) difference = -difference;
    return difference;
}

// Suggestion rules return codes; the console decides how to display them.
int getSavingSuggestion(double monthlyUnits, double hours)
{
    if (monthlyUnits >= 100 && hours > 8) return 3;
    else if (monthlyUnits >= 100) return 1;
    else if (hours > 8) return 2;
    else return 0;
}

// These helpers read the current arrays but perform no console operations.
double dailyUnitsFor(int index)
{
    return calculateDailyConsumption(powerWatts[index], quantities[index], dailyHours[index]);
}

double monthlyUnitsFor(int index)
{
    return calculateMonthlyConsumption(dailyUnitsFor(index), monthlyDays[index]);
}

double totalDailyConsumption()
{
    double total = 0;
    for (int index = 0; index < applianceCount; index++)
        total = total + dailyUnitsFor(index);
    return total;
}

double totalMonthlyConsumption()
{
    double total = 0;
    for (int index = 0; index < applianceCount; index++)
        total = total + monthlyUnitsFor(index);
    return total;
}

bool haveAppliances()
{
    if (applianceCount == 0)
    {
        cout << "No appliances added. Select option 1 first.\n";
        return false;
    }
    return true;
}

void addAppliances()
{
    if (applianceCount == MAX_APPLIANCES)
    {
        cout << "Capacity reached. Maximum 50 appliances.\n";
        return;
    }
    cout << "How many appliances to add (1-" << MAX_APPLIANCES - applianceCount << "): ";
    int numberToAdd = readNumber(1, MAX_APPLIANCES - applianceCount, true);
    for (int added = 0; added < numberToAdd && !inputEnded; added++)
    {
        int index = applianceCount;
        cout << "\nAppliance " << index + 1 << "\n";
        readApplianceName(index);
        if (inputEnded) return;
        cout << "Power in watts (0-10000): ";
        powerWatts[index] = readNumber(0, 10000, false);
        if (inputEnded) return;
        cout << "Quantity (1-50): ";
        quantities[index] = readNumber(1, 50, true);
        if (inputEnded) return;
        cout << "Daily hours (0-24): ";
        dailyHours[index] = readNumber(0, 24, false);
        if (inputEnded) return;
        cout << "Days used per month (0-31): ";
        monthlyDays[index] = readNumber(0, 31, true);
        if (inputEnded) return;
        applianceCount++; // Commit only a complete appliance record.
        cout << "Appliance added.\n";
    }
}

void viewAppliances()
{
    if (!haveAppliances()) return;
    cout << "\n--- APPLIANCE DETAILS ---\n";
    for (int index = 0; index < applianceCount; index++)
    {
        cout << index + 1 << ". ";
        displayApplianceName(index);
        cout << " | Watts: " << powerWatts[index]
             << " | Quantity: " << quantities[index]
             << " | Hours/day: " << dailyHours[index]
             << " | Days/month: " << monthlyDays[index] << "\n";
    }
}

void showConsumption()
{
    if (!haveAppliances()) return;
    cout << "\n--- ELECTRICITY CONSUMPTION ---\n";
    for (int index = 0; index < applianceCount; index++)
    {
        displayApplianceName(index);
        cout << " | Daily: " << dailyUnitsFor(index)
             << " kWh | Monthly: " << monthlyUnitsFor(index) << " kWh\n";
    }
    cout << "Total daily usage on operating days: " << totalDailyConsumption() << " kWh\n";
    cout << "Total monthly usage: " << totalMonthlyConsumption() << " kWh\n";
}

void enterRate()
{
    cout << "Rate per unit (0-1000 currency units): ";
    electricityRate = readNumber(0, 1000, false);
    if (!inputEnded) rateEntered = true;
}

void enterBudget()
{
    cout << "Monthly budget (0-1000000000 currency units): ";
    monthlyBudget = roundMoney(readNumber(0, 1000000000, false));
    if (!inputEnded) budgetEntered = true;
}

void showBill()
{
    cout << "\n--- ESTIMATED ELECTRICITY BILL ---\n";
    cout << "Rate per unit: " << electricityRate << "\n";
    for (int index = 0; index < applianceCount; index++)
    {
        displayApplianceName(index);
        double units = monthlyUnitsFor(index);
        cout << " | Monthly kWh: " << units
             << " | Estimated cost: " << roundMoney(calculateCost(units, electricityRate)) << "\n";
    }
    cout << "Total monthly kWh: " << totalMonthlyConsumption() << "\n";
    cout << "Total estimated bill: " << roundMoney(calculateCost(totalMonthlyConsumption(), electricityRate)) << "\n";
    cout << "Estimate only: excludes taxes, fixed charges and tariff slabs.\n";
}

void showBudgetComparison()
{
    double bill = calculateCost(totalMonthlyConsumption(), electricityRate);
    int comparison = compareBudget(bill, monthlyBudget);
    cout << "Monthly budget: " << monthlyBudget << "\n";
    if (comparison < 0) cout << "The estimated bill is BELOW the budget.\n";
    else if (comparison > 0) cout << "The estimated bill is ABOVE the budget.\n";
    else cout << "The estimated bill is EQUAL to the budget.\n";
    cout << "Difference: " << calculateBudgetDifference(bill, monthlyBudget) << "\n";
}

void showSuggestions()
{
    if (!haveAppliances()) return;
    cout << "\n--- ENERGY-SAVING SUGGESTIONS ---\n";
    bool specificSuggestion = false;
    for (int index = 0; index < applianceCount; index++)
    {
        int suggestion = getSavingSuggestion(monthlyUnitsFor(index), dailyHours[index]);
        if (suggestion != 0)
        {
            specificSuggestion = true;
            displayApplianceName(index);
            cout << ": ";
            if (suggestion == 1 || suggestion == 3)
                cout << "High monthly use (at least 100 kWh). Reduce optional operating hours. ";
            if (suggestion == 2 || suggestion == 3)
                cout << "Runs over 8 hours/day. Switch off when not needed, if safe. ";
            cout << "\n";
        }
    }
    if (!specificSuggestion) cout << "No appliance crosses the demonstration thresholds.\n";
    if (rateEntered && budgetEntered)
    {
        double bill = calculateCost(totalMonthlyConsumption(), electricityRate);
        if (compareBudget(bill, monthlyBudget) > 0)
            cout << "Budget exceeded: reduce unnecessary electricity consumption.\n";
    }
    else cout << "Use option 5 to enable budget-based advice.\n";
    cout << "General tips: use LED lights; use daylight; avoid unnecessary standby use.\n";
    cout << "Keep essential appliances operating as needed.\n";
}

void showMenu()
{
    cout << "\n=== ELECTRICITY BILL OPTIMIZATION SYSTEM ===\n"
         << "1. Add Appliances\n"
         << "2. View Appliance Details\n"
         << "3. Calculate Electricity Consumption\n"
         << "4. Calculate Estimated Electricity Bill\n"
         << "5. Compare Bill with Monthly Budget\n"
         << "6. View Energy-Saving Suggestions\n"
         << "7. View Complete Bill Summary\n"
         << "8. Exit\n"
         << "Enter choice (1-8): ";
}

int main()
{
    cout << fixed;
    cout.precision(2);
    int choice = 0;
    do
    {
        showMenu();
        choice = readNumber(1, 8, true);
        if (inputEnded) break;
        switch (choice)
        {
            case 1: addAppliances(); break;
            case 2: viewAppliances(); break;
            case 3: showConsumption(); break;
            case 4:
                if (haveAppliances())
                {
                    enterRate();
                    if (!inputEnded) showBill();
                }
                break;
            case 5:
                if (haveAppliances())
                {
                    enterRate();
                    if (!inputEnded) enterBudget();
                    if (!inputEnded)
                    {
                        showBill();
                        showBudgetComparison();
                    }
                }
                break;
            case 6: showSuggestions(); break;
            case 7:
                if (haveAppliances())
                {
                    enterRate();
                    if (!inputEnded) enterBudget();
                    if (!inputEnded)
                    {
                        viewAppliances();
                        showConsumption();
                        showBill();
                        showBudgetComparison();
                        showSuggestions();
                    }
                }
                break;
            case 8: cout << "Thank you. Goodbye!\n"; break;
            default: cout << "Invalid menu option.\n";
        }
    } while (choice != 8 && !inputEnded);
    if (inputEnded) cout << "\nInput ended. Program closed safely.\n";
    return 0;
}
