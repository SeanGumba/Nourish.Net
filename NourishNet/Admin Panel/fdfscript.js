const donorLocationSelect = document.getElementById('donorLocation');
const donationPlaceSelect = document.getElementById('donationPlace');
const foodTypeSelect = document.getElementById('foodType');
const quantitySelect = document.getElementById('quantity');
const form = document.getElementById('donationForm');
const progressSteps = document.querySelectorAll('.progress-step');
const formSteps = document.querySelectorAll('.form-step');
const nextButtons = document.querySelectorAll('.next-step');
const prevButtons = document.querySelectorAll('.prev-step');
const confirmationDetails = document.getElementById('confirmationDetails');

const donationPlaces = {
    Alangilan: [
        'Alangilan Central Elementary School',
        'Barangay Hall of Alangilan',
        'Alangilan (Covered Court)'
    ],
    Calicanto: [
        'Calicanto Church (Chapel)',
        'Calicanto Covered Court',
        'Calicanto Multipurpose Hall'
    ]
};

const quantityOptions = {
    CannedGoods: ['1 can', '3 cans', '5 cans', '10 cans', '20 cans', '30 cans', '40 cans', '50 cans'],
    Rice: ['1 kg', '3 kg', '5 kg', '10 kg', '20 kg', '30 kg', '40 kg', '50 kg'],
    InstantNoodles: ['3 packs', '5 packs', '10 packs', '20 packs', '30 packs', '40 packs', '50 packs'],
    BiscuitsandCrackers: ['10 packs', '20 packs', '50 packs', '100 packs'],
    PowderedMilkorCoffee: ['10 sachets', '20 sachets', '50 sachets', '100 sachets'],
    InstantOatmealorPorridge: ['10 sachets', '20 sachets', '50 sachets', '100 sachets']
};

function updateDropdown(selectElement, options) {
    selectElement.innerHTML = '<option value="">Select an option</option>';
    selectElement.disabled = !options;

    if (options) {
        options.forEach(function(option) {
            const optionElement = document.createElement('option');
            optionElement.textContent = option;
            optionElement.value = option;
            selectElement.appendChild(optionElement);
        });
    }
}

donorLocationSelect.addEventListener('change', function() {
    updateDropdown(donationPlaceSelect, donationPlaces[this.value]);
});

foodTypeSelect.addEventListener('change', function() {
    updateDropdown(quantitySelect, quantityOptions[this.value]);
});

let currentStep = 0;

function updateFormSteps() {
    formSteps.forEach((step, index) => {
        if (index === currentStep) {
            step.classList.add('active');
        } else {
            step.classList.remove('active');
        }
    });

    progressSteps.forEach((step, index) => {
        if (index <= currentStep) {
            step.classList.add('active');
        } else {
            step.classList.remove('active');
        }
    });
}

nextButtons.forEach(button => {
    button.addEventListener('click', () => {
        if (currentStep < formSteps.length - 1) {
            currentStep++;
            updateFormSteps();
        }
        if (currentStep === formSteps.length - 1) {
            updateConfirmationDetails();
        }
    });
});

prevButtons.forEach(button => {
    button.addEventListener('click', () => {
        if (currentStep > 0) {
            currentStep--;
            updateFormSteps();
        }
    });
});

function updateConfirmationDetails() {
    const formData = new FormData(form);
    let confirmationHTML = '<ul>';
    for (let [key, value] of formData.entries()) {
        let formattedKey = key.replace(/([A-Z])/g, ' $1')
                              .replace(/^./, function(str){ return str.toUpperCase(); })
                              .replace(/([a-z])(\d)/gi, '$1 $2');
        confirmationHTML += `<li><strong>${formattedKey}:</strong> ${value}</li>`;
    }
    confirmationHTML += '</ul>';
    confirmationDetails.innerHTML = confirmationHTML;
}


// Get the modal
var modal = document.getElementById("info-modal");

// Get the icon that opens the modal
var icon = document.getElementById("info-icon");

// Get the <span> element that closes the modal
var closeBtn = document.getElementsByClassName("close")[0];

// When the user clicks the icon, open the modal
icon.onclick = function() {
    modal.style.display = "block";
}

// When the user clicks on <span> (close button), close the modal
closeBtn.onclick = function() {
    modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
