//START OF DROPDOWN QUANTITY IN DONATE TO ORGs SECTION//  
const quantityOptions = {
    CannedGoods: ['100 cans', '200 cans', '300 cans', '400 cans', '500 cans'],
    Rice: ['100 kg', '200 kg', '300 kg', '400 kg', '500 kg'],
    InstantNoodles: ['100 packs', '200 packs', '300 packs', '400 packs', '500 packs'],
    BiscuitsandCrackers: ['100 packs', '200 packs', '300 packs', '400 packs', '500 packs'],
    PowderedMilkorCoffee: ['100 sachets', '200 sachets', '300 sachets', '400 sachets', '500 packs'],
    InstantOatmealorPorridge: ['100 sachets', '200 sachets', '300 sachets', '400 sachets', '500 sachets']
  };
  
  const foodTypeSelect = document.getElementById("foodTypeSelect");
  const quantitySelect = document.getElementById("quantitySelect");
  
  
  foodTypeSelect.addEventListener("change", function () {
    quantitySelect.innerHTML = '<option selected disabled>Select Food Quantity</option>';
    
    const selectedFoodType = foodTypeSelect.value;
    
    if (quantityOptions[selectedFoodType]) {
      quantityOptions[selectedFoodType].forEach(quantity => {
        const option = document.createElement("option");
        option.value = quantity;
        option.textContent = quantity;
        quantitySelect.appendChild(option);
      });
    }
  });

//END OF DROPDOWN QUANTITY IN DONATE TO ORGs SECTION//   

//START OF SEARCHBAR FUNCTIONS//
function filterTable() {
    const filter = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('#dataTable tbody tr');
  
    rows.forEach(row => {
      const fullname = row.cells[0].textContent.toLowerCase();
      if (fullname.includes(filter)) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  }
  
  const inputField = document.getElementById('searchInput');
  inputField.value = localStorage.getItem('inputText') || '';
  inputField.addEventListener('input', () => {
    localStorage.setItem('inputText', inputField.value);
  });

  filterTable();

  document.getElementById('searchInput').addEventListener('input', filterTable);
  
  document.querySelector('.search-icon').addEventListener('click', filterTable);
  
  document.getElementById('searchInput').addEventListener('keydown', function(event) {
    if (event.key === 'Enter') {
      event.preventDefault();
      filterTable();
    }
  });

//END OF SEARCHBAR FUNCTIONS//

//START OF RECIEVED FUNCTION//
var acceptButtons = document.querySelectorAll('.acceptrecievedbutton');
acceptButtons.forEach(function(button) {
  button.addEventListener('click', function() {
    var confirmAction = confirm("Approve this donation?");
    if (!confirmAction) {
      return;
    }

    var dataId = parseInt(this.getAttribute('data-id'));
    var action = this.getAttribute('id');
    var row = this.closest('tr');
    var foodtype11 = row.querySelector('.foodtype1').textContent;
    var quantity11 = parseInt(row.querySelector('.quantity1').textContent.match(/\d+/)[0]);
    console.log(foodtype11);
    console.log(quantity11);

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "index.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function() {
      if (xhr.status === 200) {
        console.log('Row accepted successfully');
        location.reload();
      } else {
        console.log('Error accepting row');
      }
    };

    xhr.send("history_id=" + dataId + "&action=" + action + "&foodtype111=" + foodtype11 + "&quantity111=" + quantity11);
  });
});

var rejectButtons = document.querySelectorAll('.rejectrecievedbutton');
rejectButtons.forEach(function(button) {
  button.addEventListener('click', function() {
    var confirmAction = confirm("Reject this donation?");
    if (!confirmAction) {
      return;
    }

    var dataId = parseInt(this.getAttribute('data-id'));
    var action = this.getAttribute('id');
    console.log(dataId);
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "index.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function() {
      if (xhr.status === 200) {
        console.log('Row deleted successfully');
        removeRow(dataId);
      } else {
        console.log('Error deleting row');
      }
    };
    xhr.send("history_id=" + dataId + "&action=" + action);
  });
});

function removeRow(dataId) {
  var row = document.querySelector(`button[data-id='${dataId}']`).closest('tr');
  if (row) {
      row.remove();
  }
}

//END OF RECIEVED FUNCTIONS//

//START OF DONATE TO ORGANIZATION FUNCTIONS
var tofvalue = '';
var amountToDeduct = 0;
var orgval = '';
var organizations = document.getElementById('orgdropdown');
organizations.addEventListener('change', function() {
  orgval = organizations.options[organizations.selectedIndex].text;
  console.log(orgval);
});

var tof = document.getElementById('foodTypeSelect');
tof.addEventListener('change', function() {
  tofvalue = tof.options[tof.selectedIndex].text.replace(/\s+/g, '');
  console.log(tofvalue);
});

var qof = document.getElementById('quantitySelect');
qof.addEventListener('change', function() { 
  amountToDeduct = document.getElementById('quantitySelect').value;
  console.log(amountToDeduct);
});


var clearselectedoptions = document.getElementById('fooddonate-btn');
clearselectedoptions.addEventListener('click', function() {
  const orgel = document.getElementById('orgdropdown');
  const foodel = document.getElementById('foodTypeSelect');
  const quanel = document.getElementById('quantitySelect');

  if (orgel.selectedIndex != 0 && foodel.selectedIndex != 0 && quanel.selectedIndex != 0) {
      var xhr = new XMLHttpRequest();
      xhr.open("POST", "index.php", true);
      xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
      xhr.onload = function() {
          if (xhr.status === 200) {
              console.log('Success');
          } else {
              console.log('Error');
          }
      };
      console.log(tofvalue, amountToDeduct);
      xhr.send("tof=" + tofvalue + "&qof=" + parseInt(amountToDeduct));

      // END OF DONATE TO ORGANIZATION FUNCTIONS

      // START OF PENDING DONATIONS FUNCTIONS
      var dummytofvalue = tofvalue;
      var dummyatd = amountToDeduct;

      switch (dummytofvalue) {
          case 'CannedGoods':
              dummytofvalue = 'Canned Goods';
              break;
          case 'Rice':
              dummytofvalue = 'Rice';
              break;
          case 'InstantNoodles':
              dummytofvalue = 'Instant Noodles';
              break;
          case 'BiscuitsandCrackers':
              dummytofvalue = 'Biscuits and Crackers';
              break;
          case 'PowderedMilkorCoffee':
              dummytofvalue = 'Powdered Milk and Coffee';
              break;
          case 'InstantOatmealorPorridge':
              dummytofvalue = 'Instant Oatmeal and Porridge';
              break;
          default:
              console.log("Invalid food type");
      }

      xhr.open("POST", "index.php", true);
      xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
      xhr.onload = function() {
          if (xhr.status === 200) {
              console.log('Success');
          } else {
              console.log('Error');
          }
      };
      xhr.send("dummytofvalue=" + dummytofvalue + "&orgval=" + orgval + "&amountdonated=" + dummyatd);

      var orgval1 = orgval;
      var amountval = dummyatd;
      var typeoffoodval = dummytofvalue;

      switch (orgval1) {
          case 'FeedingHope Foundation':
              orgval1 = 'feedinghopef@gmail.com';
              break;
          case 'BlessedMeals Network':
              orgval1 = 'blessedmealsn@gmail.com';
              break;
          case 'ShareTheLove Initiative':
              orgval1 = 'sharetheloveini@gmail.com';
              break;
          case 'NourishBridge Alliance':
              orgval1 = 'nourishbridgea@gmail.com';
              break;
          case 'FoodForAll Collective':
              orgval1 = 'foodforallcol@gmail.com';
              break;
          default:
              console.log("Invalid organization");
      }

      orgel.selectedIndex = 0;
      foodel.selectedIndex = 0;
      quanel.selectedIndex = 0;

      emailjs.init('9G_uTaxsfRH-OyaTV');
      emailjs.send('SERVICE_NO1', 'template_gkaxe74', {
          to_email: orgval1,
          message: "The donation of " + amountval + " of " + typeoffoodval + " is now In Transit",
      }).then(
          () => {
              console.log('Email sent successfully!');
              // Delay the reload by 3 seconds (3000 milliseconds)
              setTimeout(() => {
                  location.reload();
              }, 3000);
          },
          (error) => {
              console.error('Failed to send email:', error);
          }
      );
  } else {
      console.log("Please select valid options.");
  }
}); // Missing semicolon added here


var setstatus = '';
var status_id = 0;
var pendingstatus = document.getElementsByClassName('statusDropdown'); 
Array.from(pendingstatus).forEach(function(dropdown) {
  dropdown.addEventListener('change', function() {
    status_id = parseInt(this.getAttribute('data-id'));
    setstatus = dropdown.options[dropdown.selectedIndex].value;
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "index.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function() {
      if (xhr.status === 200) {
        console.log('Status changed');
      } else {
        console.log('Error: Status not changed');
      }
    }
    console.log(setstatus, status_id)
    xhr.send("setstatus=" + setstatus + "&status_id=" + status_id);
  });
});

document.getElementById('searchInput2').addEventListener('input', function () {
  const filter = this.value.toLowerCase();
  const rows = document.querySelectorAll('.hidethistr');

  rows.forEach(row => {
      const status = row.querySelector('.statusDropdown').value.toLowerCase();
      
      if (status.includes(filter)) {
          row.style.display = '';
      } else {
          row.style.display = 'none';
      }
  });
});


