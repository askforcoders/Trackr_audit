// const maxBackDaysForEntryDateAllRegister = 78; // Change this value anytime (Example: 7, 15, 30)
// not using above code since 17-07-2025


const startDate = new Date("2025-04-30");
const today = new Date();

// Normalize both dates to midnight to avoid time zone differences
startDate.setHours(0, 0, 0, 0);
today.setHours(0, 0, 0, 0);

const diffInMs = today - startDate;
const maxBackDaysForEntryDateAllRegister = Math.floor(diffInMs / (1000 * 60 * 60 * 24));






var generatorStoreIds = [2, 16, 47, 65, 200, 382, 426,438,507];


console.log(maxBackDaysForEntryDateAllRegister);

////////////////////////////////Test/////////////////////////




// console.log(maxBackDaysForEntryDateAllRegisterTest); // 👈 Only the days value


