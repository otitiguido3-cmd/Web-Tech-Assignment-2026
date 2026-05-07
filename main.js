// Wroking on the dynamic messages
let getGreeting = document.querySelector(".dynamic-greetings");
//  Creating the new element
let newElement = document.createElement("h2")

// Invoking the time function
let date = new Date()
let currentHours = date.getHours()

// console.log(currentHours);

// Creating the new varible to hold the dynamic messages depending on the tim of the day
let newTxtMsg;

// Checking for the time and displaying the different messages
if (currentHours >= 4 && currentHours < 12) {
    newTxtMsg = "Hi 🖐️ there, Good Morning Champion!";
}else if (currentHours >=12 && currentHours < 18){
    newTxtMsg = "Hello Champion, Good Afternoon!";
}
else if (currentHours >=18 && currentHours < 22){
    newTxtMsg = "Hi 🤝, Good Evening!";
}

    
else {
    newTxtMsg = "Bye 🖐️, Have a Restful Night!!";
}
// console.log(newTxtMsg);


// Creating the text node
let newTextNode = document.createTextNode(newTxtMsg);

// Appending the text node to the new element
newElement.appendChild(newTextNode);

// Displaying the element in the actual website
getGreeting.appendChild(newElement);
// console.log(newElement)

// setting the attributes for styling the elements
newElement.setAttribute("class", "welcome-message")

// Appling the actual styling to the element
newElement.style.cssText = "font-family: Aerial; color: purple; text-align: left; margin-left: 70px; font-size: 30px"



// Timer
day_data  = new Date()
currentDay = day_data.getDay() //Grabbing the day

months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"]
days = ["Sunday","Monday", "Tuesday", "Wednesday", "Friday", "Saturday"] 
// Displaying the date
document.getElementById("day").textContent = days[currentDay];

// Grabbing the month, day, year
current_month = day_data.getMonth();
current_date = day_data.getDate();
current_year = day_data.getFullYear();

// Displaying the months, date, year
document.getElementById("m-d-y").textContent = `${months[current_month]} ${current_date}, ${current_year}`;


// working on the time
// current_hour = day_data.getHours();
// current_minutes = day_data.getMinutes();
// // current_seconds = day_data.getSeconds();
// am_pm = " ";


// document.getElementById("time").textContent = `${current_hour}: ${current_minutes}`




