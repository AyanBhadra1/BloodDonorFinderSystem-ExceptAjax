var donors = [
  { id: 1, name: "Rahim Uddin", blood: "A+", district: "Dhaka", phone: "01711111111", lastDonation: "2026-07-10", verified: true },
  { id: 2, name: "Karim Hossain", blood: "B+", district: "Chattogram", phone: "01822222222", lastDonation: "2026-08-02", verified: true },
  { id: 3, name: "Salma Akter", blood: "O+", district: "Dhaka", phone: "01933333333", lastDonation: "2026-06-15", verified: true },
  { id: 4, name: "Tanvir Ahmed", blood: "AB+", district: "Sylhet", phone: "01644444444", lastDonation: "2026-09-20", verified: false },
  { id: 5, name: "Nusrat Jahan", blood: "A-", district: "Khulna", phone: "01555555555", lastDonation: "2026-05-28", verified: true },
  { id: 6, name: "Arif Billah", blood: "O-", district: "Dhaka", phone: "01366666666", lastDonation: "2026-08-25", verified: true },
  { id: 7, name: "Mitu Rahman", blood: "B-", district: "Rajshahi", phone: "01477777777", lastDonation: "2026-07-30", verified: false },
  { id: 8, name: "Sakib Hasan", blood: "AB-", district: "Barishal", phone: "01788888888", lastDonation: "2026-06-05", verified: true }
];

var requests = [
  { id: 1, patient: "Patient A", blood: "A+", hospital: "Dhaka Medical College", district: "Dhaka", dateNeeded: "2026-11-18", units: 2, contact: "01700000001", status: "Pending" },
  { id: 2, patient: "Patient B", blood: "O-", hospital: "Chattogram Medical College", district: "Chattogram", dateNeeded: "2026-11-17", units: 1, contact: "01700000002", status: "Pending" },
  { id: 3, patient: "Patient C", blood: "B+", hospital: "Sylhet MAG Osmani Medical", district: "Sylhet", dateNeeded: "2026-11-19", units: 3, contact: "01700000003", status: "Pending" },
  { id: 4, patient: "Patient D", blood: "AB+", hospital: "Khulna Medical College", district: "Khulna", dateNeeded: "2026-11-20", units: 2, contact: "01700000004", status: "Fulfilled" },
  { id: 5, patient: "Patient E", blood: "O+", hospital: "Rajshahi Medical College", district: "Rajshahi", dateNeeded: "2026-11-18", units: 1, contact: "01700000005", status: "Pending" }
];

var history = [
  { id: 1, donor: "Rahim Uddin", hospital: "Dhaka Medical College", date: "2026-07-10", units: 1 },
  { id: 2, donor: "Salma Akter", hospital: "Red Crescent", date: "2026-06-15", units: 1 }
];

var subscribers = [];
var hospitals = [];
var announcements = [
  { id: 1, title: "Urgent: O Negative Blood Needed", text: "We urgently need O negative blood donors. Please contact us if you can donate." },
  { id: 2, title: "Thank You to Our Donors", text: "Thank you to everyone who donated blood this month. Your kindness saves lives." }
];
var camps = [
  { id: 1, name: "Dhaka Blood Donation Camp", district: "Dhaka", date: "2026-12-05" },
  { id: 2, name: "Chattogram Blood Donation Camp", district: "Chattogram", date: "2026-12-12" }
];
var confirmations = [];

function getParam(name) {
  var query = window.location.search;
  if (query === "") { return null; }
  var parts = query.substring(1).split("&");
  for (var i = 0; i < parts.length; i++) {
    var pair = parts[i].split("=");
    if (pair[0] === name) {
      if (pair.length > 1) { return decodeURIComponent(pair[1]); }
      return "";
    }
  }
  return null;
}

function daysSince(dateString) {
  var then = new Date(dateString + "T00:00:00");
  var now = new Date();
  var diff = now.getTime() - then.getTime();
  return Math.floor(diff / (1000 * 60 * 60 * 24));
}

function isEligible(lastDonation) {
  return daysSince(lastDonation) >= 90;
}

function nextId(list) {
  var max = 0;
  for (var i = 0; i < list.length; i++) {
    if (list[i].id > max) { max = list[i].id; }
  }
  return max + 1;
}
