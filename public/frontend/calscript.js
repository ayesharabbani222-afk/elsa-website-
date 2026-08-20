




// document.addEventListener('DOMContentLoaded', function () {
//   // Form state
//   const formState = {
//     currentStep: 0,
//     totalSteps: 10,
//     constructionType: '',
//     city: '',
//     propertySize: '',
//     selectedPackage: 'basic',
//     isCommercial: false,
//     commercialType: '',
//     commercialCity: '',
//     commercialSize: '',
  
//     roomPrices: {
//       bedroom: 0,
//       bathroom: 0,
//       drawing: 0,
//       kitchen: 0,
//       laundry: 0
//     },
//     commercialPrices: {},
//     roomPrices: {},

//     updatePrices(newPrices) {
//       // Update commercial prices
//       this.commercialPrices = newPrices.commercialPrices || {};

//       // Update room prices (ensure it's an object, not array)
//       this.roomPrices = newPrices.roomPrices || {};

//       // Update other prices if needed
//       this.packagePrices = newPrices.packagePrices || this.packagePrices;
//       this.additionalCosts = {
//         ...this.additionalCosts,
//         ...(newPrices.additionalCosts || {})
//       };
//     },
//     roomCounts: {
//       bedroom: 0,
//       bathroom: 0,
//       drawing: 0,
//       kitchen: 0,
//       laundry: 0
//     },
  
//     sizeBasePrices: {
//       '7-10marla': 0,
//       '12-14marla': 0,
//       '1-2kanal': 0,
//       '5kanal': 0
//     },
   

//     additionalCosts: {
//       geyser: 0,
//       geyserCount: 0,
//       waterPump: 0,
//       hasWaterPump: false,
//       installation: 0,
//       hasInstallation: false
//     },
//     currentEstimate: 0,

//     init() {
//       const savedState = localStorage.getItem('constructionFormState');

//       // First load any saved commercial estimate
//       const savedCommercialEstimate = localStorage.getItem('commercialEstimatedCost');
//       if (savedCommercialEstimate) {
//         this.currentEstimate = parseInt(savedCommercialEstimate);
//       }

//       if (savedState) {
//         const parsed = JSON.parse(savedState);
//         this.currentStep = parsed.currentStep || 0;
//         this.isCommercial = parsed.isCommercial || false;

//         // Residential properties
//         this.constructionType = parsed.constructionType;
//         this.city = parsed.city;
//         this.propertySize = parsed.propertySize;
//         this.selectedPackage = parsed.selectedPackage || 'basic';

//         // Commercial properties
//         this.commercialType = parsed.commercialType || '';
//         this.commercialCity = parsed.commercialCity || '';
//         this.commercialSize = parsed.commercialSize || '';

//         // Use saved commercial estimate if available
//         if (parsed.commercialEstimate) {
//           this.currentEstimate = parsed.commercialEstimate;
//         }
//         this.additionalCosts.geyserCount = 0;
//         // Common properties
//         this.roomCounts = parsed.roomCounts || this.roomCounts;
//         this.additionalCosts = parsed.additionalCosts || this.additionalCosts;

//         this.restoreSelections();

//         // Update estimates based on current step
//         if (this.isCommercial) {
//           if (this.currentStep === 14) {
//             this.updateCommercialEstimateDisplay();
//           }
//         } else {
//           if (this.currentStep >= 5) {
//             // this.calculateEstimate();
//           }
//           if (this.currentStep >= 6) {
//             this.calculateRoomEstimate();
//           }
//         }
//       }

//       this.updateForm();
//       this.updateProgressBar();
//       this.updateSlugs();
//     },

//     //         updateCommercialEstimateDisplay() {
//     //           const formattedEstimate = this.currentEstimate.toLocaleString();
//     //           document.getElementById('commercial-estimated-cost').textContent = `Rs. ${formattedEstimate}`;

//     //           // const lowerRange = (this.currentEstimate - 50000).toLocaleString();
//     //           // const higherRange = (this.currentEstimate + 50000).toLocaleString();
//     //           const onePercentcomm = total * 0.01;
//     // const roundedRangess = Math.round(onePercentcomm / 1000) * 1000; // Rounds to nearest 1000

//     // document.getElementById('commercial-lower-range').textContent = (total - roundedRangess).toLocaleString();
//     // document.getElementById('commercial-higher-range').textContent = (total + roundedRangess).toLocaleString();

//     //           // document.getElementById('commercial-lower-range').textContent = lowerRange;
//     //           // document.getElementById('commercial-higher-range').textContent = higherRange;
//     //         } ,

//     updateCommercialEstimateDisplay() {
//       // Format and display main estimate
//       const formattedEstimate = this.currentEstimate.toLocaleString();
//       document.getElementById('commercial-estimated-cost').textContent = `Rs. ${formattedEstimate}`;

//       // Calculate dynamic range (1% rounded to nearest 1000)
//       const onePercentRange = this.currentEstimate * 0.01;
//       const roundedRange = Math.round(onePercentRange / 1000) * 1000;

//       // Calculate and display ranges
//       const lowerRange = (this.currentEstimate - roundedRange).toLocaleString();
//       const higherRange = (this.currentEstimate + roundedRange).toLocaleString();

//       document.getElementById('commercial-lower-range').textContent = lowerRange;
//       document.getElementById('commercial-higher-range').textContent = higherRange;
//     },
//     reset() {
//       // Clear localStorage
//       localStorage.removeItem('constructionFormState');
//       localStorage.removeItem('commercialEstimatedCost');

//       // Reset all state
//       this.currentStep = 0;
//       this.constructionType = '';
//       this.city = '';
//       this.propertySize = '';
//       this.selectedPackage = 'basic';
//       this.isCommercial = false;
//       this.commercialType = '';
//       this.commercialCity = '';
//       this.commercialSize = '';

//       // Reset room counts
//       this.roomCounts = { bedroom: 0, bathroom: 0, drawing: 0, kitchen: 0, laundry: 0 };

//       // Reset additional costs
//       //   this.additionalCosts = {
//       //     geyser: 25000,
//       //     geyserCount: 0,
//       //     waterPump: 35000,
//       //     hasWaterPump: false,
//       //     installation: 50000,
//       //     hasInstallation: false
//       //   };

//       this.currentEstimate = 0;

//       // Reset UI selections
//       document.querySelectorAll('.selected').forEach(el => el.classList.remove('selected'));
//       document.querySelectorAll('.other-input').forEach(input => {
//         input.style.display = 'none';
//         input.value = '';
//       });

//       // Reset counters
//       Object.keys(this.roomCounts).forEach(r => {
//         document.getElementById(`${r}-value`).textContent = 0;
//       });

//       document.getElementById('geyser-count').textContent = 0;

//       // Rebuild UI
//       this.updateForm();
//       this.updateProgressBar();
//       this.updateSlugs();
//     },

//     // updateSlugs() {
//     //   const bar = document.getElementById('selection-slugs');
//     //   const parts = [];

//     //   // Common selections for both flows
//     //   if (this.city) {
//     //     const cityName = this.city === 'other' || this.commercialCity === 'other'
//     //       ? document.getElementById(this.isCommercial ? 'other-commercial-city-input' : 'other-city-input').value || '(your city)'
//     //       : this.city || this.commercialCity;
//     //     parts.push(`City: ${cityName}`);
//     //   }

//     //   if (this.isCommercial) {
//     //     // Commercial flow specific slugs
//     //     if (this.commercialType) {
//     //       parts.push(`Type: ${this.commercialType.replace('-', ' ')}`);
//     //     }

//     //     if (this.commercialSize) {
//     //       const sizeName = this.commercialSize === 'other'
//     //         ? document.getElementById('other-commercial-size-input').value || '(your size)'
//     //         : `${this.commercialSize} Sq.ft`;
//     //       parts.push(`Size: ${sizeName}`);
//     //     }
//     //     if (this.commercialCity) {
//     //       const cityName = this.commercialCity === 'other'
//     //         ? document.getElementById('other-commercial-city-input').value || '(your city)'
//     //         : this.commercialCity;
//     //       parts.push(`City: ${cityName}`);
//     //     }
//     //   } else {
//     //     // Residential flow specific slugs
//     //     if (this.constructionType) {
//     //       parts.push(`Type: ${this.constructionType}`);
//     //     }

//     //     if (this.propertySize) {
//     //       const sizeName = this.propertySize === 'other'
//     //         ? document.getElementById('other-size-input').value || '(your size)'
//     //         : this.propertySize.includes('marla')
//     //           ? this.propertySize
//     //           : `${this.propertySize} Marla`;
//     //       parts.push(`Size: ${sizeName}`);
//     //     }

//     //     if (this.propertySize === '<6marla' && this.selectedPackage) {
//     //       parts.push(`Package: ${this.selectedPackage}`);
//     //     }

//     //     if (this.propertySize !== '<6marla') {
//     //       const rc = this.roomCounts;
//     //       const roomParts = [];
//     //       if (rc.bedroom) roomParts.push(`${rc.bedroom} Bed`);
//     //       if (rc.bathroom) roomParts.push(`${rc.bathroom} Bath`);
//     //       if (rc.drawing) roomParts.push(`${rc.drawing} Drawing`);
//     //       if (rc.kitchen) roomParts.push(`${rc.kitchen} Kitchen`);
//     //       if (rc.laundry) roomParts.push(`${rc.laundry} Laundry`);
//     //       if (roomParts.length) {
//     //         parts.push(`Rooms: ${roomParts.join(', ')}`);
//     //       }
//     //     }
//     //   }

//     //   // Common additional features
//     //   if (this.additionalCosts.geyserCount > 0) {
//     //     parts.push(`Geysers: ${this.additionalCosts.geyserCount}`);
//     //   }

//     //   if (this.additionalCosts.hasWaterPump) {
//     //     parts.push(`Pump: ${this.additionalCosts.hasWaterPump ? 'Yes' : 'No'}`);
//     //   }

//     //   if (this.additionalCosts.hasInstallation) {
//     //     parts.push(`Installation: ${this.additionalCosts.hasInstallation ? 'Yes' : 'No'}`);
//     //   }

//     //   // Render as slugs
//     //   // bar.innerHTML = parts.length > 0
//     //   //   ? parts.map(text => `<span class="slug">${text}</span>`).join(' ')
//     //   //   : '';
//     //   bar.innerHTML = parts.length > 0
//     //     ? `<ul style="padding-left: 20px; margin: 0;">` +
//     //     parts.map(text => `<li>${text}</li>`).join('') +
//     //     `</ul>`
//     //     : '';

//     // },


// updateSlugs() {
//   const bar = document.getElementById('selection-slugs');
//   if (!bar) return;

//   const parts = [];

//   // ✅ City (works for both flows)
//   const rawCity = this.isCommercial ? this.commercialCity : this.city;
//   if (rawCity) {
//     const cityInputId = this.isCommercial ? 'other-commercial-city-input' : 'other-city-input';
//     const cityName =
//       rawCity === 'other'
//         ? (document.getElementById(cityInputId)?.value || '(your city)')
//         : rawCity;

//     parts.push(`City: ${cityName}`);
//   }

//   if (this.isCommercial) {
//     // ✅ Commercial slugs
//     if (this.commercialType) {
//       parts.push(`Type: ${this.commercialType.replace(/-/g, ' ')}`);
//     }

//     if (this.commercialSize) {
//       const sizeName =
//         this.commercialSize === 'other'
//           ? (document.getElementById('other-commercial-size-input')?.value || '(your size)')
//           : `${this.commercialSize} Sq.ft`;

//       parts.push(`Size: ${sizeName}`);
//     }
//   } else {
//     // ✅ Residential slugs
//     if (this.constructionType) {
//       parts.push(`Type: ${this.constructionType}`);
//     }

//     if (this.propertySize) {
//       const sizeName =
//         this.propertySize === 'other'
//           ? (document.getElementById('other-size-input')?.value || '(your size)')
//           : this.propertySize.includes('marla')
//             ? this.propertySize
//             : `${this.propertySize} Marla`;

//       parts.push(`Size: ${sizeName}`);
//     }

//     if (this.propertySize === '<6marla' && this.selectedPackage) {
//       parts.push(`Package: ${this.selectedPackage}`);
//     }

//     if (this.propertySize && this.propertySize !== '<6marla') {
//       const rc = this.roomCounts || {};
//       const roomParts = [];
//       if (rc.bedroom) roomParts.push(`${rc.bedroom} Bed`);
//       if (rc.bathroom) roomParts.push(`${rc.bathroom} Bath`);
//       if (rc.drawing) roomParts.push(`${rc.drawing} Drawing`);
//       if (rc.kitchen) roomParts.push(`${rc.kitchen} Kitchen`);
//       if (rc.laundry) roomParts.push(`${rc.laundry} Laundry`);
//       if (roomParts.length) parts.push(`Rooms: ${roomParts.join(', ')}`);
//     }
//   }

//   // ✅ Common extras
//   if ((this.additionalCosts?.geyserCount || 0) > 0) {
//     parts.push(`Geysers: ${this.additionalCosts.geyserCount}`);
//   }

//   if (this.additionalCosts?.hasWaterPump) {
//     parts.push(`Pump: Yes`);
//   }

//   if (this.additionalCosts?.hasInstallation) {
//     parts.push(`Installation: Yes`);
//   }

//   // ✅ Render list
//   bar.innerHTML = parts.length
//     ? `<ul style="padding-left: 20px; margin: 0;">${parts.map(t => `<li>${t}</li>`).join('')}</ul>`
//     : `<div style="color:#64748b;font-size:13px;">No selections yet</div>`;

//   // ✅ Selection count (works even if element missing — it will create it)
//   const countText = `${parts.length} selections`;

//   let countEl = document.getElementById('selection-count');

//   if (!countEl) {
//     const header = document.querySelector('#exampleModal .result-modal-header');
//     if (header) {
//       countEl = document.createElement('p');
//       countEl.id = 'selection-count';
//       countEl.className = 'result-modal-sub';
//       header.appendChild(countEl);
//     }
//   }

//   if (countEl) countEl.textContent = countText;
// },






//     restoreSelections() {
//       // Residential flow selections
//       if (this.constructionType) {
//         const residentialTypeOption = document.querySelector(`#step1 .option[data-value="${this.constructionType}"]`);
//         if (residentialTypeOption) residentialTypeOption.classList.add('selected');
//       }

//       // City selection (common for both flows)
//       if (this.city || this.commercialCity) {
//         const city = this.city || this.commercialCity;
//         const isCommercialCity = !!this.commercialCity;

//         if (city === 'other') {
//           const otherCityOption = isCommercialCity
//             ? document.getElementById('other-commercial-city')
//             : document.getElementById('other-city');
//           const otherCityInput = isCommercialCity
//             ? document.getElementById('other-commercial-city-input')
//             : document.getElementById('other-city-input');

//           if (otherCityOption) otherCityOption.classList.add('selected');
//           if (otherCityInput) {
//             otherCityInput.style.display = 'block';
//             otherCityInput.value = isCommercialCity
//               ? this.commercialCityValue || ''
//               : this.cityValue || '';
//           }
//         } else {
//           const selector = isCommercialCity
//             ? `#step12 .option[data-value="${city}"]`
//             : `#step2 .option[data-value="${city}"]`;
//           const cityOption = document.querySelector(selector);
//           if (cityOption) cityOption.classList.add('selected');
//         }
//       }

//       document.getElementById('geyser-count').textContent = this.additionalCosts.geyserCount;

//       // Property Size (separate for residential/commercial)
//       if (this.propertySize) {
//         if (this.propertySize === 'other') {
//           document.getElementById('other-size').classList.add('selected');
//           document.getElementById('other-size-input').style.display = 'block';
//           document.getElementById('other-size-input').value = this.propertySizeValue || '';
//         } else {
//           const sizeOption = document.querySelector(`#step3 .option[data-value="${this.propertySize}"]`);
//           if (sizeOption) sizeOption.classList.add('selected');
//         }
//       }

//       if (this.commercialSize) {
//         if (this.commercialSize === 'other') {
//           document.getElementById('other-commercial-size').classList.add('selected');
//           document.getElementById('other-commercial-size-input').style.display = 'block';
//           document.getElementById('other-commercial-size-input').value = this.commercialSizeValue || '';
//         } else {
//           const commercialSizeOption = document.querySelector(`#step13 .option[data-value="${this.commercialSize}"]`);
//           if (commercialSizeOption) commercialSizeOption.classList.add('selected');
//         }
//       }

//       // Commercial Type
//       if (this.commercialType) {
//         const commercialTypeOption = document.querySelector(`#step11 .option[data-value="${this.commercialType}"]`);
//         if (commercialTypeOption) commercialTypeOption.classList.add('selected');
//       }

//       // Residential Package
//       if (this.selectedPackage) {
//         const packageOption = document.querySelector(`#step4 .option[data-value="${this.selectedPackage}"]`);
//         if (packageOption) packageOption.classList.add('selected');
//       }

//       // Room counts
//       for (const room in this.roomCounts) {
//         const roomElement = document.getElementById(`${room}-value`);
//         if (roomElement) roomElement.textContent = this.roomCounts[room];
//       }

//       // Additional options
//       const geyserCountElement = document.getElementById('geyser-count');
//       if (geyserCountElement) geyserCountElement.textContent = this.additionalCosts.geyserCount;
//       this.updateGeyserDisplay();

//       // Water pump selection
//       const waterPumpYes = document.querySelector('#step8 .yes-no-btn[data-choice="yes"]');
//       const waterPumpNo = document.querySelector('#step8 .yes-no-btn[data-choice="no"]');
//       if (waterPumpYes && waterPumpNo) {
//         waterPumpYes.classList.toggle('selected', this.additionalCosts.hasWaterPump);
//         waterPumpNo.classList.toggle('selected', !this.additionalCosts.hasWaterPump);
//       }

//       // Installation selection
//       const installYes = document.querySelector('#step9 .yes-no-btn[data-choice="yes"]');
//       const installNo = document.querySelector('#step9 .yes-no-btn[data-choice="no"]');
//       if (installYes && installNo) {
//         installYes.classList.toggle('selected', this.additionalCosts.hasInstallation);
//         installNo.classList.toggle('selected', !this.additionalCosts.hasInstallation);
//       }
//     },


//     nextStep() {
//       if (this.isCommercial) {
//         // Commercial flow navigation
//         if (this.currentStep < 14) {
//           // Validate current step before proceeding
//           if (this.currentStep === 11 && !this.commercialType) {
//             alert('Please select commercial type');
//             return;
//           }
//           if (this.currentStep === 12 && !this.commercialCity) {
//             if (this.commercialCity === 'other' && !document.getElementById('other-commercial-city-input').value) {
//               alert('Please enter your city name');
//               return;
//             }
//             alert('Please select a city');
//             return;
//           }
//           if (this.currentStep === 13 && !this.commercialSize) {
//             if (this.commercialSize === 'other' && !document.getElementById('other-commercial-size-input').value) {
//               alert('Please enter property size');
//               return;
//             }
//             alert('Please select property size');
//             return;
//           }

//           this.currentStep++;

//           // Calculate estimate when reaching results step
//           if (this.currentStep === 14) {
//             this.calculateCommercialEstimate();
//           }

//           this.updateForm();
//           this.updateCommercialProgressBar();
//           this.saveState();
//         }
//       } else {
//         // Existing residential flow (keep your current code)
//         if (this.currentStep < this.totalSteps) {
//           // Only apply special step skipping when moving from property size selection
//           if (this.currentStep === 3) {
//             if (this.propertySize === '<6marla') {
//               this.currentStep = 4; // Go to package selection
//             } else {
//               this.currentStep = 6; // Skip to room selection
//             }
//           }
//           // For all other steps, just go to next step normally
//           else {
//             this.currentStep++;
//           }

//           this.calculateEstimate();
//           this.updateForm();
//           this.updateProgressBar();
//           this.saveState();
//         }
//       }
//     },





//     prevStep() {
//       if (this.isCommercial) {
//         // Commercial flow back navigation
//         if (this.currentStep > 11) {
//           this.currentStep--;
//         } else if (this.currentStep === 11) {
//           // Go back to start (Step 0)
//           this.currentStep = 0;
//           this.isCommercial = false;
//         }
//       } else {
//         // Residential flow back navigation
//         if (this.currentStep > 1) {
//           // Handle special cases when going back
//           if (this.currentStep === 6) {
//             this.currentStep = 3; // Back to property size from rooms
//           } else if (this.currentStep === 4) {
//             this.currentStep = 3; // Back to property size from package
//           } else {
//             // Normal back navigation
//             this.currentStep--;
//           }
//         } else if (this.currentStep === 1) {
//           // Go back to start (Step 0)
//           this.currentStep = 0;
//         }
//       }

//       this.updateForm();
//       this.updateProgressBar();
//       this.saveState();
//     },





//     updateForm() {
//       // Hide all steps first
//       document.querySelectorAll('.form-step').forEach(step => {
//         step.classList.remove('active');
//       });

//       if (this.currentStep === 7) {
//         document.getElementById('geyser-count').textContent = this.additionalCosts.geyserCount;
//         this.updateGeyserDisplay();
//       }

//       // Show current step
//       // document.getElementById(`step${this.currentStep}`).classList.add('active');
//       const stepEl = document.getElementById(`step${this.currentStep}`);
// if (stepEl) {
//   stepEl.classList.add('active');
// } else {
//   console.warn('Step element not found. Resetting to step 0.');
//   this.currentStep = 0;
//   this.updateForm();
//   return;
// }


//       // Navigation buttons logic
//       const isCommercialStep = this.currentStep >= 11 && this.currentStep <= 14;
//       const isResidentialFinalStep = this.currentStep === 5 || this.currentStep === 10;

//       // Show back button on all steps except Step 0
//       document.getElementById('back-btn').classList.toggle('hidden', this.currentStep === 0);

//       // Hide next button on final steps and Step 0
//       document.getElementById('next-btn').classList.toggle('hidden',
//         this.currentStep === 0 ||
//         (isCommercialStep ? this.currentStep === 14 : isResidentialFinalStep));

//       // Only show calculate button on Step 4
//       document.getElementById('calculate-btn').classList.toggle('hidden',
//         this.currentStep !== 4);
//     },


//     updateProgressBar() {
//       let progressPercentage = 0;

//       if (this.currentStep === 0) {
//         // Start screen - 0% progress
//         progressPercentage = 0;
//       }
//       else if (this.isCommercial) {
//         // Commercial flow (Steps 11-14)
//         const commercialSteps = 4;
//         const currentCommercialStep = this.currentStep - 10;
//         progressPercentage = ((currentCommercialStep) / commercialSteps) * 100;
//       }
//       else {
//         // Residential flow
//         if (this.propertySize === '<6marla') {
//           // <6 Marla flow (Steps 1-5)
//           const residentialSteps = 5;
//           progressPercentage = ((this.currentStep) / residentialSteps) * 100;
//         } else {
//           // >6 Marla flow (Steps 1-3,6-10)
//           const residentialSteps = 8;
//           let currentResidentialStep = this.currentStep <= 3 ? this.currentStep : this.currentStep - 2;
//           progressPercentage = ((currentResidentialStep) / residentialSteps) * 100;
//         }
//       }

//       // Ensure percentage stays between 0-100
//       progressPercentage = Math.min(100, Math.max(0, progressPercentage));
//       document.getElementById('progress-bar').style.width = `${progressPercentage}%`;
//       document.getElementById('progress-percentage').textContent = `${Math.round(progressPercentage)}%`;
//     },

//     saveState() {
//       const stateToSave = {
//         currentStep: this.currentStep,
//         isCommercial: this.isCommercial,

//         // Residential properties
//         constructionType: this.constructionType,
//         city: this.city,
//         cityValue: this.city === 'other' ? document.getElementById('other-city-input').value : '',
//         propertySize: this.propertySize,
//         propertySizeValue: this.propertySize === 'other' ? document.getElementById('other-size-input').value : '',
//         selectedPackage: this.selectedPackage,

//         // Commercial properties
//         commercialType: this.commercialType,
//         commercialCity: this.commercialCity,
//         commercialCityValue: this.commercialCity === 'other'
//           ? document.getElementById('other-commercial-city-input').value
//           : '',
//         commercialSize: this.commercialSize,
//         commercialSizeValue: this.commercialSize === 'other'
//           ? document.getElementById('other-commercial-size-input').value
//           : '',
//         commercialEstimate: this.currentEstimate,

//         // Common properties
//         roomCounts: this.roomCounts,
//         additionalCosts: this.additionalCosts,
//         currentEstimate: this.currentEstimate
//       };

//       localStorage.setItem('constructionFormState', JSON.stringify(stateToSave));
//       this.updateSlugs();
//     },

//     calculateCommercialEstimate() {
//       let basePrice = 0;

//       if (this.commercialSize in this.commercialPrices) {
//         basePrice = this.commercialPrices[this.commercialSize];
//       } else if (this.commercialSize === 'other') {
//         const customSize = parseInt(document.getElementById('other-commercial-size-input').value) || 0;
//         basePrice = customSize * 4000; // Rs.4000 per sq.ft as sample calculation
//       }

//       this.currentEstimate = basePrice;

//       // Save to localStorage
//       localStorage.setItem('commercialEstimatedCost', this.currentEstimate);

//       // Also save to the form state
//       this.saveState();

//       // Update display
//       this.updateCommercialEstimateDisplay();
//     }
//     ,
//     updateCommercialProgressBar() {
//       const totalSteps = 4; // Steps 11-14
//       const currentProgressStep = this.currentStep - 10; // Convert to 1-4 range
//       const progressPercentage = ((currentProgressStep - 1) / (totalSteps - 1)) * 100;
//       document.getElementById('progress-bar').style.width = `${progressPercentage}%`;
//       document.getElementById('progress-percentage').textContent = `${Math.round(progressPercentage)}%`;
//     },

//     // calculateEstimate() {
//     //   let basePrice = 0;

//     //   if (this.propertySize === '<6marla') {
//     //     basePrice = this.packagePrices[this.selectedPackage];
//     //     this.currentEstimate = basePrice;
//     //     document.getElementById('estimated-cost').textContent = `Rs. ${basePrice.toLocaleString()}`;
//     //     // document.getElementById('lower-range').textContent = (basePrice - 50000).toLocaleString();
//     //     // document.getElementById('higher-range').textContent = (basePrice + 50000).toLocaleString();
//     //     const onePercent = basePrice * 0.01;
//     //     let roundedRange;

//     //     if (onePercent < 5000) {
//     //       roundedRange = Math.round(onePercent / 1000) * 1000; // Round to 1000 if < 5000
//     //     } else {
//     //       roundedRange = Math.round(onePercent / 5000) * 5000; // Round to 5000 if ≥ 5000
//     //     }

//     //     document.getElementById('lower-range').textContent = (basePrice - roundedRange).toLocaleString();
//     //     document.getElementById('higher-range').textContent = (basePrice + roundedRange).toLocaleString();
//     //   } else {
//     //     // Calculate room estimate first
//     //     this.calculateRoomEstimate();

//     //     // Calculate total with all additions
//     //     let total = this.currentEstimate;

//     //     // Add geyser cost if on step 7 or beyond
//     //     if (this.currentStep >= 7) {
//     //       total += this.additionalCosts.geyserCount * this.additionalCosts.geyser;
//     //     }

//     //     // Add water pump if on step 8 or beyond and selected
//     //     if (this.currentStep >= 8 && this.additionalCosts.hasWaterPump) {
//     //       total += this.additionalCosts.waterPump;
//     //     }

//     //     // Add installation if on step 9 or beyond and selected
//     //     if (this.currentStep >= 9 && this.additionalCosts.hasInstallation) {
//     //       total += this.additionalCosts.installation;
//     //     }

//     //     // Update the display based on current step
//     //     if (this.currentStep === 7) {
//     //       document.getElementById('geyser-estimated-cost').textContent =
//     //         `Rs. ${total.toLocaleString()}`;
//     //     } else if (this.currentStep === 8) {
//     //       document.getElementById('pump-estimated-cost').textContent =
//     //         `Rs. ${total.toLocaleString()}`;
//     //     } else if (this.currentStep === 9) {
//     //       document.getElementById('setup-estimated-cost').textContent =
//     //         `Rs. ${total.toLocaleString()}`;
//     //     } else if (this.currentStep === 10) {
//     //       document.getElementById('final-cost').textContent = `Rs. ${total.toLocaleString()}`;
//     //       const onePercent = total * 0.01;
//     //       const roundedRange = Math.round(onePercent / 1000) * 1000; // Rounds to nearest 1000

//     //       document.getElementById('final-lower-range').textContent = (total - roundedRange).toLocaleString();
//     //       document.getElementById('final-higher-range').textContent = (total + roundedRange).toLocaleString();
//     //     }
//     //   }
//     // },

// calculateEstimate() {
//   // Helper function for dynamic range calculation
// if (!this.packagePrices || Object.keys(this.packagePrices).length === 0) {
//   console.warn('Package prices not yet loaded. Skipping estimate.');
//   return;
// }


//   const calculateDynamicRange = (price) => {
//     const onePercent = price * 0.01;
//     return onePercent < 5000 
//       ? Math.round(onePercent / 1000) * 1000  // Round to nearest 1000 if <5000
//       : Math.round(onePercent / 5000) * 5000; // Round to nearest 5000 if ≥5000
//   };

//   if (this.propertySize === '<6marla') {
//     // Base package calculation
//     basePrice = this.packagePrices[this.selectedPackage];
//     this.currentEstimate = basePrice;
    
//     // Display main estimate
//     document.getElementById('estimated-cost').textContent = `Rs. ${basePrice.toLocaleString()}`;
    
//     // Calculate and display dynamic range
//     const range = calculateDynamicRange(basePrice);
//     document.getElementById('lower-range').textContent = (basePrice - range).toLocaleString();
//     document.getElementById('higher-range').textContent = (basePrice + range).toLocaleString();
//   } else {
//     // Calculate room estimate first
//     this.calculateRoomEstimate();
//     let total = this.currentEstimate;

//     // Add additional costs based on current step
//     if (this.currentStep >= 7) total += this.additionalCosts.geyserCount * this.additionalCosts.geyser;
//     if (this.currentStep >= 8 && this.additionalCosts.hasWaterPump) total += this.additionalCosts.waterPump;
//     if (this.currentStep >= 9 && this.additionalCosts.hasInstallation) total += this.additionalCosts.installation;

//     // Update display based on current step
//     const displayElements = {
//       7: { id: 'geyser-estimated-cost', showRange: false },
//       8: { id: 'pump-estimated-cost', showRange: false },
//       9: { id: 'setup-estimated-cost', showRange: false },
//       10: { id: 'final-cost', showRange: true }
//     };

//     if (displayElements[this.currentStep]) {
//       const { id, showRange } = displayElements[this.currentStep];
//       document.getElementById(id).textContent = `Rs. ${total.toLocaleString()}`;
      
//       if (showRange) {
//         const range = calculateDynamicRange(total);
//         document.getElementById('final-lower-range').textContent = (total - range).toLocaleString();
//         document.getElementById('final-higher-range').textContent = (total + range).toLocaleString();
//       }
//     }
//   }
// },


//     calculateRoomEstimate() {
//       let total = 0;

//       // Calculate based on room counts
//       for (const room in this.roomCounts) {
//         const roomPrice = this.roomPrices[room] || 0; // Default to 0 if price not found
//         const roomCount = this.roomCounts[room] || 0;
//         total += roomCount * roomPrice;
//       }

//       // Add base price based on property size
//       if (this.propertySize in this.sizeBasePrices) {
//         total += this.sizeBasePrices[this.propertySize] || 0;
//       }

//       this.currentEstimate = total;

//       // Update the display
//       if (this.currentStep === 6) {
//         document.getElementById('room-estimated-cost').textContent = `Rs. ${total.toLocaleString()}`;
//       }
//     },

//     updateRoomCount(room, change) {
//       let newValue = this.roomCounts[room] + change;
//       newValue = Math.max(0, newValue);

//       this.roomCounts[room] = newValue;
//       document.getElementById(`${room}-value`).textContent = newValue;
//       this.calculateRoomEstimate();
//       this.saveState();
//     },
//     updateGeyserCount(change) {
//       // Get current count (default to 0 if undefined)
//       let currentCount = this.additionalCosts.geyserCount || 0;

//       // Calculate new value
//       let newValue = currentCount + change;
//       newValue = Math.max(0, newValue); // Don't go below 0

//       // Update state
//       this.additionalCosts.geyserCount = newValue;

//       // Update display
//       document.getElementById('geyser-count').textContent = newValue;
//       this.updateGeyserDisplay();

//       // Recalculate and save
//       this.calculateEstimate();
//       this.saveState();
//     },

//     updateGeyserDisplay() {
//       const count = this.additionalCosts.geyserCount || 0;
//       const geyserCost = count * this.additionalCosts.geyser;
//       const total = this.currentEstimate + geyserCost;

//       document.getElementById('geyser-estimated-cost').textContent =
//         `Rs. ${total.toLocaleString()}`;
//     },

//     setWaterPump(hasPump) {
//       this.additionalCosts.hasWaterPump = hasPump;
//       const pumpElements = document.querySelectorAll('#step8 .yes-no-btn');
//       pumpElements.forEach(el => el.classList.remove('selected'));

//       if (hasPump) {
//         document.querySelector('#step8 .yes-no-btn[data-choice="yes"]').classList.add('selected');
//       } else {
//         document.querySelector('#step8 .yes-no-btn[data-choice="no"]').classList.add('selected');
//       }

//       this.calculateEstimate();
//       this.saveState();
//     },

//     setInstallation(hasInstallation) {
//       this.additionalCosts.hasInstallation = hasInstallation;
//       const installElements = document.querySelectorAll('#step9 .yes-no-btn');
//       installElements.forEach(el => el.classList.remove('selected'));

//       if (hasInstallation) {
//         document.querySelector('#step9 .yes-no-btn[data-choice="yes"]').classList.add('selected');
//       } else {
//         document.querySelector('#step9 .yes-no-btn[data-choice="no"]').classList.add('selected');
//       }

//       this.calculateEstimate();
//       this.saveState();
//     }
//   };

//   $.ajax({
//     url: '/prices',
//     method: 'GET',
//     success: function (data) {
//       if (data) {
//         formState.updatePrices(data);
//         // Recalculate estimates if needed
//   if (formState.currentStep >= 5) {
//       formState.calculateEstimate();
//     }
//     if (formState.currentStep >= 6) {
//       formState.calculateRoomEstimate();
//     }


//         if (formState.currentStep > 0) {
//           formState.calculateEstimate();
//           formState.calculateRoomEstimate();
//         }
//       }
//     },
//     error: function (xhr, status, error) {
//       console.error('Error fetching prices:', error);
//       // Fallback to default prices if API fails
//       formState.updatePrices({
//         commercialPrices: {},
//         roomPrices: {},
//         packagePrices: {},
//         additionalCosts: {}
//       });
//     }
//   });












//     // ========== WhatsApp Share Functionality ==========
//     function buildWhatsAppMessage() {
//         const state = formState;
//         let message = "*Construction Estimate Summary*\n\n";

//         // Common information
//         if (state.isCommercial) {
//             message += "*Type:* Commercial\n";
//             if (state.commercialType) {
//                 const type = state.commercialType.replace(/-/g, ' ');
//                 message += `*Project:* ${type}\n`;
//             }
//             if (state.commercialCity) {
//                 let city = state.commercialCity;
//                 if (city === 'other') {
//                     city = document.getElementById('other-commercial-city-input')?.value || 'your city';
//                 }
//                 message += `*City:* ${city}\n`;
//             }
//             if (state.commercialSize) {
//                 let size = state.commercialSize;
//                 if (size === 'other') {
//                     size = document.getElementById('other-commercial-size-input')?.value || 'your size';
//                 } else {
//                     size += ' sq.ft';
//                 }
//                 message += `*Size:* ${size}\n`;
//             }
//         } else {
//             // Residential
//             message += "*Type:* Residential\n";
//             if (state.constructionType) {
//                 message += `*Project:* ${state.constructionType.replace(/-/g, ' ')}\n`;
//             }
//             if (state.city) {
//                 let city = state.city;
//                 if (city === 'other') {
//                     city = document.getElementById('other-city-input')?.value || 'your city';
//                 }
//                 message += `*City:* ${city}\n`;
//             }
//             if (state.propertySize) {
//                 let size = state.propertySize;
//                 if (size === 'other') {
//                     size = document.getElementById('other-size-input')?.value || 'your size';
//                 }
//                 message += `*Size:* ${size}\n`;
//             }

//             // Package for <6 Marla
//             if (state.propertySize === '<6marla' && state.selectedPackage) {
//                 message += `*Package:* ${state.selectedPackage}\n`;
//             }

//             // Rooms for >6 Marla
//             if (state.propertySize && state.propertySize !== '<6marla') {
//                 const rc = state.roomCounts;
//                 const roomParts = [];
//                 if (rc.bedroom) roomParts.push(`${rc.bedroom} Bed`);
//                 if (rc.bathroom) roomParts.push(`${rc.bathroom} Bath`);
//                 if (rc.drawing) roomParts.push(`${rc.drawing} Drawing`);
//                 if (rc.kitchen) roomParts.push(`${rc.kitchen} Kitchen`);
//                 if (rc.laundry) roomParts.push(`${rc.laundry} Laundry`);
//                 if (roomParts.length) {
//                     message += `*Rooms:* ${roomParts.join(', ')}\n`;
//                 }
//             }
//         }

//         // Additional features (common to both)
//         if (state.additionalCosts.geyserCount > 0) {
//             message += `*Geysers:* ${state.additionalCosts.geyserCount}\n`;
//         }
//         if (state.additionalCosts.hasWaterPump) {
//             message += `*Water Pump:* Yes\n`;
//         }
//         if (state.additionalCosts.hasInstallation) {
//             message += `*Installation:* Yes\n`;
//         }

//         // Final cost with dynamic range
//         let finalCost = 0;
//         let lowerRange = 0;
//         let higherRange = 0;

//         if (state.isCommercial) {
//             finalCost = state.currentEstimate;
//             const range = Math.round(finalCost * 0.01 / 1000) * 1000;
//             lowerRange = finalCost - range;
//             higherRange = finalCost + range;
//         } else if (state.propertySize === '<6marla') {
//             finalCost = state.currentEstimate;
//             const range = (finalCost * 0.01 < 5000) 
//                 ? Math.round(finalCost * 0.01 / 1000) * 1000
//                 : Math.round(finalCost * 0.01 / 5000) * 5000;
//             lowerRange = finalCost - range;
//             higherRange = finalCost + range;
//         } else {
//             finalCost = state.currentEstimate;
//             const range = Math.round(finalCost * 0.01 / 1000) * 1000;
//             lowerRange = finalCost - range;
//             higherRange = finalCost + range;
//         }

//         message += `*Total Estimate:* Rs. ${finalCost.toLocaleString()}\n`;
//         message += `   (Range: Rs. ${lowerRange.toLocaleString()} – Rs. ${higherRange.toLocaleString()})\n\n`;
//         message += `_Get in touch with us for more details!_`;

//         return encodeURIComponent(message);
//     }

//     // // WhatsApp share button click handler
//     // document.querySelectorAll('.whatsapp-btn').forEach(btn => {
//     //     btn.addEventListener('click', function(e) {
//     //         e.preventDefault();
//     //         const message = buildWhatsAppMessage();
//     //         const whatsappUrl = `https://wa.me/?text=${message}`;
//     //         window.open(whatsappUrl, '_blank');
//     //     });
//     // });
//     // ========== End WhatsApp Share ==========







//   // after init, wire up the Reset button
//   document.getElementById('reset-btn').addEventListener('click', () => {
//     if (confirm('This will clear all your selections and start over. Proceed?')) {
//       formState.reset();
//     }
//   });
//   document.getElementById('reset-btn-commercial').addEventListener('click', () => {
//     if (confirm('This will clear all your selections and start over. Proceed?')) {
//       formState.reset();
//     }
//   });




//   // Initialize form
//   formState.init();
  
  
  
  
  
  
// //   document.querySelectorAll('.whatsapp-btn').forEach(btn => {
// //     btn.addEventListener('click', function(e) {
// //         e.preventDefault();
// //         try {
// //             const message = buildWhatsAppMessage();
// //             console.log("WhatsApp message:", decodeURIComponent(message)); // for debugging
// //             // const phoneNumber = '923056041005'; // replace with your number
// //               const whatsappNumber = "{{ $site_settings['phone_number_sec'] ?? '923056041005' }}";
// //             const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${message}`;
// //             console.log("WhatsApp URL:", whatsappUrl);
// //             // Use window.location.href for same tab redirect, or window.open
// //             window.location.href = whatsappUrl; // redirects in same tab
// //             // Alternatively, if you want new tab: window.open(whatsappUrl, '_blank');
// //         } catch (error) {
// //             console.error("WhatsApp share error:", error);
// //             alert("Could not open WhatsApp. Please try again.");
// //         }
// //     });
// // });
  
  
//   document.querySelectorAll('.whatsapp-btn').forEach(btn => {
//     btn.addEventListener('click', function(e) {
//         e.preventDefault();
//         try {
//             const message = buildWhatsAppMessage();
//             // ✅ YEH VARIABLE UPAR SE AA RAHA HAI
//             const phoneNumber = whatsappNumber; 
//             const whatsappUrl = `https://wa.me/${phoneNumber}?text=${message}`;
//             window.open(whatsappUrl, '_blank');
//         } catch (error) {
//             console.error("WhatsApp share error:", error);
//             alert("Could not open WhatsApp. Please try again.");
//         }
//     });
// });
  
  
  
  
  
  
  
  
  
  

//   // Step 1: Construction Type
//   document.querySelectorAll('#step1 .option').forEach(option => {
//     option.addEventListener('click', function () {
//       document.querySelectorAll('#step1 .option').forEach(opt => {
//         opt.classList.remove('selected');
//       });
//       this.classList.add('selected');
//       formState.constructionType = this.getAttribute('data-value');
//       formState.saveState();
//       formState.nextStep();
//     });
//   });

//   // Step 2: City Selection
//   document.querySelectorAll('#step2 .option').forEach(option => {
//     option.addEventListener('click', function () {
//       document.querySelectorAll('#step2 .option').forEach(opt => {
//         opt.classList.remove('selected');
//       });
//       this.classList.add('selected');

//       if (this.id === 'other-city') {
//         document.getElementById('other-city-input').style.display = 'block';
//         formState.city = 'other';
//       } else {
//         document.getElementById('other-city-input').style.display = 'none';
//         formState.city = this.getAttribute('data-value');
//       }
//       formState.saveState();
//     });
//   });

//   // Other city input
//   document.getElementById('other-city-input').addEventListener('input', function () {
//     formState.saveState();
//   });

//   // Step 3: Property Size
//   document.querySelectorAll('#step3 .option').forEach(option => {
//     option.addEventListener('click', function () {
//       document.querySelectorAll('#step3 .option').forEach(opt => {
//         opt.classList.remove('selected');
//       });
//       this.classList.add('selected');

//       if (this.id === 'other-size') {
//         document.getElementById('other-size-input').style.display = 'block';
//         formState.propertySize = 'other';
//       } else {
//         document.getElementById('other-size-input').style.display = 'none';
//         formState.propertySize = this.getAttribute('data-value');
//       }

//       formState.saveState();
//     });
//   });

//   // Other size input
//   document.getElementById('other-size-input').addEventListener('input', function () {
//     formState.propertySize = 'other';
//     formState.saveState();
//   });

//   // Step 4: Package Selection
//   document.querySelectorAll('#step4 .option').forEach(option => {
//     option.addEventListener('click', function () {
//       document.querySelectorAll('#step4 .option').forEach(opt => {
//         opt.classList.remove('selected');
//       });
//       this.classList.add('selected');
//       formState.selectedPackage = this.getAttribute('data-value');
//       formState.saveState();
//     });
//   });

//   // Room counter buttons
//   document.querySelectorAll('.counter-btn').forEach(btn => {
//     btn.addEventListener('click', function (e) {
//       e.preventDefault();
//       const room = this.getAttribute('data-room');
//       const isPlus = this.classList.contains('plus');
//       formState.updateRoomCount(room, isPlus ? 1 : -1);
//     });
//   });

//   // Geyser counter buttons
//   document.getElementById('add-geyser').addEventListener('click', function (e) {
//     e.preventDefault();
//     formState.updateGeyserCount(1);
//   });

//   document.getElementById('remove-geyser').addEventListener('click', function (e) {
//     e.preventDefault();
//     formState.updateGeyserCount(-1);
//   });

//   // Water pump options
//   document.querySelectorAll('#step8 .yes-no-btn').forEach(btn => {
//     btn.addEventListener('click', function () {
//       const choice = this.getAttribute('data-choice');
//       formState.setWaterPump(choice === 'yes');
//     });
//   });

//   // Installation options
//   document.querySelectorAll('#step9 .yes-no-btn').forEach(btn => {
//     btn.addEventListener('click', function () {
//       const choice = this.getAttribute('data-choice');
//       formState.setInstallation(choice === 'yes');
//     });
//   });


//   // Step 0: Start (Residential vs Commercial)
//   // Step 0: Start (Residential vs Commercial)
//   document.querySelectorAll('#step0 .option').forEach(option => {
//     option.addEventListener('click', function () {
//       document.querySelectorAll('#step0 .option').forEach(opt => {
//         opt.classList.remove('selected');
//       });
//       this.classList.add('selected');

//       formState.isCommercial = this.getAttribute('data-value') === 'commercial';
//       if (formState.isCommercial) {
//         formState.currentStep = 11; // Start commercial flow
//       } else {
//         formState.currentStep = 1;  // Start residential flow
//       }
//       formState.updateForm();
//       formState.updateProgressBar();
//       formState.saveState();
//     });
//   });

//   // Step 11: Commercial Type
//   document.querySelectorAll('#step11 .option').forEach(option => {
//     option.addEventListener('click', function () {
//       document.querySelectorAll('#step11 .option').forEach(opt => {
//         opt.classList.remove('selected');
//       });
//       this.classList.add('selected');
//       formState.commercialType = this.getAttribute('data-value');
//       formState.saveState();
//       formState.nextStep();
//     });
//   });

//   // Step 12: Commercial City
//   // Step 12: Commercial City
//   document.querySelectorAll('#step12 .option').forEach(option => {
//     option.addEventListener('click', function () {
//       document.querySelectorAll('#step12 .option').forEach(opt => {
//         opt.classList.remove('selected');
//       });
//       this.classList.add('selected');

//       formState.commercialCity = this.getAttribute('data-value');
//       if (this.id === 'other-commercial-city') {
//         document.getElementById('other-commercial-city-input').style.display = 'block';
//       } else {
//         document.getElementById('other-commercial-city-input').style.display = 'none';
//       }
//       formState.saveState();
//       formState.updateSlugs(); // Explicitly update slugs after city selection
//     });
//   });

//   // Step 13: Commercial Size
//   document.querySelectorAll('#step13 .option').forEach(option => {
//     option.addEventListener('click', function () {
//       document.querySelectorAll('#step13 .option').forEach(opt => {
//         opt.classList.remove('selected');
//       });
//       this.classList.add('selected');
//       formState.commercialSize = this.getAttribute('data-value');
//       if (this.id === 'other-commercial-size') {
//         document.getElementById('other-commercial-size-input').style.display = 'block';
//       } else {
//         document.getElementById('other-commercial-size-input').style.display = 'none';
//         // Calculate immediately when a predefined size is selected
//         formState.calculateCommercialEstimate();
//       }
//       formState.saveState();
//     });
//   });

//   // Other commercial city input
//   document.getElementById('other-commercial-city-input').addEventListener('input', function () {
//     formState.commercialCity = 'other';
//     formState.calculateCommercialEstimate();
//     formState.saveState();
//   });

//   // Other commercial size input
//   document.getElementById('other-commercial-size-input').addEventListener('input', function () {
//     formState.commercialSize = 'other';
//     formState.calculateCommercialEstimate();
//     formState.saveState();
//   });
//   // Navigation buttons
//   document.getElementById('back-btn').addEventListener('click', function () {
//     formState.prevStep();
//   });

//   document.getElementById('next-btn').addEventListener('click', function () {
//     const currentStep = formState.currentStep;
//     if (currentStep === 13) {
//       if (!formState.commercialSize) {
//         alert('Please select a property size or enter your size');
//         return;
//       }
//       if (formState.commercialSize === 'other' && !document.getElementById('other-commercial-size-input').value) {
//         alert('Please enter your property size');
//         return;
//       }
//       // Calculate the estimate before proceeding
//       formState.calculateCommercialEstimate();
//     }
//     if (currentStep === 2) {
//       if (!formState.city) {
//         alert('Please select a city or enter your city name');
//         return;
//       }
//       if (formState.city === 'other' && !document.getElementById('other-city-input').value) {
//         alert('Please enter your city name');
//         return;
//       }
//     }
//     else if (currentStep === 3) {
//       if (!formState.propertySize) {
//         alert('Please select a property size or enter your size');
//         return;
//       }
//       if (formState.propertySize === 'other' && !document.getElementById('other-size-input').value) {
//         alert('Please enter your property size');
//         return;
//       }
//     }

//     formState.nextStep();
//   });

//   // Calculate button (for package selection)
//   document.getElementById('calculate-btn').addEventListener('click', function () {
//     if (formState.propertySize === '<6marla' && !formState.selectedPackage) {
//       alert('Please select a package');
//       return;
//     }
//     formState.nextStep();
//   });
// });










document.addEventListener('DOMContentLoaded', function () {
  
  // SweetAlert2 configuration
  const Swal = window.Swal;
  
  // Helper function to show SweetAlert error messages
  function showSwalError(message) {
    Swal.fire({
      icon: 'error',
      title: 'Oops...',
      text: message,
      confirmButtonColor: '#3085d6',
      confirmButtonText: 'OK',
      timer: 3000,
      timerProgressBar: true
    });
  }
  
  // Helper function to show SweetAlert success messages
  function showSwalSuccess(message) {
    Swal.fire({
      icon: 'success',
      title: 'Success!',
      text: message,
      confirmButtonColor: '#3085d6',
      timer: 2000,
      showConfirmButton: false
    });
  }
  
  // Helper function to show SweetAlert confirmation dialog
  async function showSwalConfirm(message) {
    const result = await Swal.fire({
      title: 'Are you sure?',
      text: message,
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, proceed',
      cancelButtonText: 'Cancel'
    });
    return result.isConfirmed;
  }

  function showEmsDisclaimer(callback) {
    Swal.fire({
      title: 'Calculation Disclaimer',
      html: `<div style="text-align: left; font-size: 14px; color: #4b5563; line-height: 1.6;">
               Please note that the budget and cost estimates generated by this calculator are based on average equipment rates, standard installation packages, and standard room automation counts. 
               <br><br>
               Actual pricing may vary based on structural layout, specific hardware model choices, and custom engineering requirements.
             </div>`,
      icon: 'info',
      showCancelButton: true,
      confirmButtonText: 'I Understand, View Estimate',
      confirmButtonColor: '#0ea5e9',
      cancelButtonText: 'Cancel'
    }).then((result) => {
      if (result.isConfirmed) {
        callback();
      }
    });
  }

  // Form state
  const formState = {
    currentStep: 0,
    totalSteps: 10,
    constructionType: '',
    city: '',
    propertySize: '',
    selectedPackage: 'basic',
    isCommercial: false,
    commercialType: '',
    commercialCity: '',
    commercialSize: '',
  
    roomPrices: {
      bedroom: 0,
      bathroom: 0,
      drawing: 0,
      kitchen: 0,
      laundry: 0
    },
    commercialPrices: {},
    roomPrices: {},

    updatePrices(newPrices) {
      this.commercialPrices = newPrices.commercialPrices || {};
      this.roomPrices = newPrices.roomPrices || {};
      this.packagePrices = newPrices.packagePrices || this.packagePrices;
      this.additionalCosts = {
        ...this.additionalCosts,
        ...(newPrices.additionalCosts || {})
      };
    },
    roomCounts: {
      bedroom: 0,
      bathroom: 0,
      drawing: 0,
      kitchen: 0,
      laundry: 0
    },
  
    sizeBasePrices: {
      '7-10marla': 80000,
      '12-14marla': 120000,
      '1-2kanal': 180000,
      '5kanal': 300000
    },
   

    additionalCosts: {
      geyser: 0,
      geyserCount: 0,
      waterPump: 0,
      hasWaterPump: false,
      installation: 0,
      hasInstallation: false
    },
    currentEstimate: 0,

    init() {
      const savedState = localStorage.getItem('constructionFormState');

      const savedCommercialEstimate = localStorage.getItem('commercialEstimatedCost');
      if (savedCommercialEstimate) {
        this.currentEstimate = parseInt(savedCommercialEstimate);
      }

      if (savedState) {
        const parsed = JSON.parse(savedState);
        this.currentStep = parsed.currentStep || 0;
        this.isCommercial = parsed.isCommercial || false;

        this.constructionType = parsed.constructionType;
        this.city = parsed.city;
        this.propertySize = parsed.propertySize;
        this.selectedPackage = parsed.selectedPackage || 'basic';

        this.commercialType = parsed.commercialType || '';
        this.commercialCity = parsed.commercialCity || '';
        this.commercialSize = parsed.commercialSize || '';

        if (parsed.commercialEstimate) {
          this.currentEstimate = parsed.commercialEstimate;
        }
        this.additionalCosts.geyserCount = 0;
        this.roomCounts = parsed.roomCounts || this.roomCounts;
        this.additionalCosts = parsed.additionalCosts || this.additionalCosts;

        this.restoreSelections();

        if (this.isCommercial) {
          if (this.currentStep === 14) {
            this.updateCommercialEstimateDisplay();
          }
        } else {
          if (this.currentStep >= 5) {
            // this.calculateEstimate();
          }
          if (this.currentStep >= 6) {
            this.calculateRoomEstimate();
          }
        }
      }

      this.updateForm();
      this.updateProgressBar();
      this.updateSlugs();
    },

    updateCommercialEstimateDisplay() {
      const formattedEstimate = this.currentEstimate.toLocaleString();
      document.getElementById('commercial-estimated-cost').textContent = `Rs. ${formattedEstimate}`;

      const onePercentRange = this.currentEstimate * 0.01;
      const roundedRange = Math.round(onePercentRange / 1000) * 1000;

      const lowerRange = (this.currentEstimate - roundedRange).toLocaleString();
      const higherRange = (this.currentEstimate + roundedRange).toLocaleString();

      document.getElementById('commercial-lower-range').textContent = lowerRange;
      document.getElementById('commercial-higher-range').textContent = higherRange;
    },
    
    reset() {
      localStorage.removeItem('constructionFormState');
      localStorage.removeItem('commercialEstimatedCost');

      this.currentStep = 0;
      this.constructionType = '';
      this.city = '';
      this.propertySize = '';
      this.selectedPackage = 'basic';
      this.isCommercial = false;
      this.commercialType = '';
      this.commercialCity = '';
      this.commercialSize = '';

      this.roomCounts = { bedroom: 0, bathroom: 0, drawing: 0, kitchen: 0, laundry: 0 };

      this.currentEstimate = 0;

      document.querySelectorAll('.selected').forEach(el => el.classList.remove('selected'));
      document.querySelectorAll('.other-input').forEach(input => {
        input.style.display = 'none';
        input.value = '';
      });

      Object.keys(this.roomCounts).forEach(r => {
        document.getElementById(`${r}-value`).textContent = 0;
      });

      document.getElementById('geyser-count').textContent = 0;

      this.updateForm();
      this.updateProgressBar();
      this.updateSlugs();
    },

    updateSlugs() {
      const bar = document.getElementById('selection-slugs');
      if (!bar) return;

      const parts = [];

      const rawCity = this.isCommercial ? this.commercialCity : this.city;
      if (rawCity) {
        const cityInputId = this.isCommercial ? 'other-commercial-city-input' : 'other-city-input';
        const cityName =
          rawCity === 'other'
            ? (document.getElementById(cityInputId)?.value || '(your city)')
            : rawCity;

        parts.push(`City: ${cityName}`);
      }

      if (this.isCommercial) {
        if (this.commercialType) {
          parts.push(`Type: ${this.commercialType.replace(/-/g, ' ')}`);
        }

        if (this.commercialSize) {
          const sizeName =
            this.commercialSize === 'other'
              ? (document.getElementById('other-commercial-size-input')?.value || '(your size)')
              : `${this.commercialSize} Sq.ft`;

          parts.push(`Size: ${sizeName}`);
        }
      } else {
        if (this.constructionType) {
          parts.push(`Type: ${this.constructionType}`);
        }

        if (this.propertySize) {
          const sizeName =
            this.propertySize === 'other'
              ? (document.getElementById('other-size-input')?.value || '(your size)')
              : this.propertySize.includes('marla')
                ? this.propertySize
                : `${this.propertySize} Marla`;

          parts.push(`Size: ${sizeName}`);
        }

        if (this.propertySize === '<6marla' && this.selectedPackage) {
          parts.push(`Package: ${this.selectedPackage}`);
        }

        if (this.propertySize && this.propertySize !== '<6marla') {
          const rc = this.roomCounts || {};
          const roomParts = [];
          if (rc.bedroom) roomParts.push(`${rc.bedroom} Bed`);
          if (rc.bathroom) roomParts.push(`${rc.bathroom} Bath`);
          if (rc.drawing) roomParts.push(`${rc.drawing} Drawing`);
          if (rc.kitchen) roomParts.push(`${rc.kitchen} Kitchen`);
          if (rc.laundry) roomParts.push(`${rc.laundry} Laundry`);
          if (roomParts.length) parts.push(`Rooms: ${roomParts.join(', ')}`);
        }
      }

      if ((this.additionalCosts?.geyserCount || 0) > 0) {
        parts.push(`Geysers: ${this.additionalCosts.geyserCount}`);
      }

      if (this.additionalCosts?.hasWaterPump) {
        parts.push(`Pump: Yes`);
      }

      if (this.additionalCosts?.hasInstallation) {
        parts.push(`Installation: Yes`);
      }

      bar.innerHTML = parts.length
        ? `<ul style="padding-left: 20px; margin: 0;">${parts.map(t => `<li>${t}</li>`).join('')}</ul>`
        : `<div style="color:#64748b;font-size:13px;">No selections yet</div>`;

      const countText = `${parts.length} selections`;

      let countEl = document.getElementById('selection-count');

      if (!countEl) {
        const header = document.querySelector('#exampleModal .result-modal-header');
        if (header) {
          countEl = document.createElement('p');
          countEl.id = 'selection-count';
          countEl.className = 'result-modal-sub';
          header.appendChild(countEl);
        }
      }

      if (countEl) countEl.textContent = countText;
    },

    restoreSelections() {
      if (this.constructionType) {
        const residentialTypeOption = document.querySelector(`#step1 .option[data-value="${this.constructionType}"]`);
        if (residentialTypeOption) residentialTypeOption.classList.add('selected');
      }

      if (this.city || this.commercialCity) {
        const city = this.city || this.commercialCity;
        const isCommercialCity = !!this.commercialCity;

        if (city === 'other') {
          const otherCityOption = isCommercialCity
            ? document.getElementById('other-commercial-city')
            : document.getElementById('other-city');
          const otherCityInput = isCommercialCity
            ? document.getElementById('other-commercial-city-input')
            : document.getElementById('other-city-input');

          if (otherCityOption) otherCityOption.classList.add('selected');
          if (otherCityInput) {
            otherCityInput.style.display = 'block';
            otherCityInput.value = isCommercialCity
              ? this.commercialCityValue || ''
              : this.cityValue || '';
          }
        } else {
          const selector = isCommercialCity
            ? `#step12 .option[data-value="${city}"]`
            : `#step2 .option[data-value="${city}"]`;
          const cityOption = document.querySelector(selector);
          if (cityOption) cityOption.classList.add('selected');
        }
      }

      document.getElementById('geyser-count').textContent = this.additionalCosts.geyserCount;

      if (this.propertySize) {
        if (this.propertySize === 'other') {
          document.getElementById('other-size').classList.add('selected');
          document.getElementById('other-size-input').style.display = 'block';
          document.getElementById('other-size-input').value = this.propertySizeValue || '';
        } else {
          const sizeOption = document.querySelector(`#step3 .option[data-value="${this.propertySize}"]`);
          if (sizeOption) sizeOption.classList.add('selected');
        }
      }

      if (this.commercialSize) {
        if (this.commercialSize === 'other') {
          document.getElementById('other-commercial-size').classList.add('selected');
          document.getElementById('other-commercial-size-input').style.display = 'block';
          document.getElementById('other-commercial-size-input').value = this.commercialSizeValue || '';
        } else {
          const commercialSizeOption = document.querySelector(`#step13 .option[data-value="${this.commercialSize}"]`);
          if (commercialSizeOption) commercialSizeOption.classList.add('selected');
        }
      }

      if (this.commercialType) {
        const commercialTypeOption = document.querySelector(`#step11 .option[data-value="${this.commercialType}"]`);
        if (commercialTypeOption) commercialTypeOption.classList.add('selected');
      }

      if (this.selectedPackage) {
        const packageOption = document.querySelector(`#step4 .option[data-value="${this.selectedPackage}"]`);
        if (packageOption) packageOption.classList.add('selected');
      }

      for (const room in this.roomCounts) {
        const roomElement = document.getElementById(`${room}-value`);
        if (roomElement) roomElement.textContent = this.roomCounts[room];
      }

      const geyserCountElement = document.getElementById('geyser-count');
      if (geyserCountElement) geyserCountElement.textContent = this.additionalCosts.geyserCount;
      this.updateGeyserDisplay();

      const waterPumpYes = document.querySelector('#step7 #water-pump-toggles .yes-no-btn[data-choice="yes"]');
      const waterPumpNo = document.querySelector('#step7 #water-pump-toggles .yes-no-btn[data-choice="no"]');
      if (waterPumpYes && waterPumpNo) {
        waterPumpYes.classList.toggle('selected', this.additionalCosts.hasWaterPump);
        waterPumpNo.classList.toggle('selected', !this.additionalCosts.hasWaterPump);
      }

      const installYes = document.querySelector('#step7 #installation-toggles .yes-no-btn[data-choice="yes"]');
      const installNo = document.querySelector('#step7 #installation-toggles .yes-no-btn[data-choice="no"]');
      if (installYes && installNo) {
        installYes.classList.toggle('selected', this.additionalCosts.hasInstallation);
        installNo.classList.toggle('selected', !this.additionalCosts.hasInstallation);
      }
    },

    nextStep() {
      if (this.isCommercial) {
        if (this.currentStep < 14) {
          if (this.currentStep === 11 && !this.commercialType) {
            showSwalError('Please select commercial type');
            return;
          }
          if (this.currentStep === 12 && !this.commercialCity) {
            if (this.commercialCity === 'other' && !document.getElementById('other-commercial-city-input').value) {
              showSwalError('Please enter your city name');
              return;
            }
            showSwalError('Please select a city');
            return;
          }
          if (this.currentStep === 13 && !this.commercialSize) {
            if (this.commercialSize === 'other' && !document.getElementById('other-commercial-size-input').value) {
              showSwalError('Please enter property size');
              return;
            }
            showSwalError('Please select property size');
            return;
          }

          if (this.currentStep === 9) {
            if (!validateContactDetails()) return;
            showEmsDisclaimer(() => {
              this.currentStep = 14;
              this.calculateCommercialEstimate();
              submitEmsEstimate();
              this.updateForm();
              this.updateCommercialProgressBar();
              this.saveState();
            });
            return;
          } else if (this.currentStep === 13) {
            this.currentStep = 9;
          } else {
            this.currentStep++;
          }

          this.updateForm();
          this.updateCommercialProgressBar();
          this.saveState();
        }
      } else {
        if (this.currentStep < this.totalSteps) {
          if (this.currentStep === 1 && !this.constructionType) {
            showSwalError('Please select a construction type');
            return;
          }
          
          if (this.currentStep === 2 && !this.city) {
            showSwalError('Please select a city or enter your city name');
            return;
          }
          if (this.currentStep === 2 && this.city === 'other' && !document.getElementById('other-city-input').value.trim()) {
            showSwalError('Please enter your city name');
            return;
          }
          
          if (this.currentStep === 3 && !this.propertySize) {
            showSwalError('Please select a property size or enter your size');
            return;
          }
          if (this.currentStep === 3 && this.propertySize === 'other' && !document.getElementById('other-size-input').value.trim()) {
            showSwalError('Please enter your property size');
            return;
          }
          
          if (this.currentStep === 4 && !this.selectedPackage) {
            showSwalError('Please select a package');
            return;
          }

          if (this.currentStep === 6) {
            const totalRooms = (this.roomCounts.bedroom || 0) + 
                               (this.roomCounts.bathroom || 0) + 
                               (this.roomCounts.drawing || 0) + 
                               (this.roomCounts.kitchen || 0) + 
                               (this.roomCounts.laundry || 0);
            if (totalRooms === 0) {
              showSwalError('Please select at least 1 room to automate.');
              return;
            }
          }

          if (this.currentStep === 9) {
            if (!validateContactDetails()) return;
            showEmsDisclaimer(() => {
              if (this.propertySize === '<6marla') {
                this.currentStep = 5;
              } else {
                this.currentStep = 10;
              }
              submitEmsEstimate();
              this.calculateEstimate();
              this.updateForm();
              this.updateProgressBar();
              this.saveState();
            });
            return;
          } else if (this.currentStep === 3) {
            if (this.propertySize === '<6marla') {
              this.currentStep = 4;
            } else {
              this.currentStep = 6;
            }
          } else if (this.currentStep === 4) {
            this.currentStep = 9;
          } else if (this.currentStep === 7) {
            this.currentStep = 9;
          } else {
            this.currentStep++;
          }

          this.calculateEstimate();

          this.updateForm();
          this.updateProgressBar();
          this.saveState();
        }
      }
    },

    prevStep() {
      if (this.isCommercial) {
        if (this.currentStep === 14) {
          this.currentStep = 9;
        } else if (this.currentStep === 9) {
          this.currentStep = 13;
        } else if (this.currentStep > 11) {
          this.currentStep--;
        } else if (this.currentStep === 11) {
          this.currentStep = 0;
          this.isCommercial = false;
        }
      } else {
        if (this.currentStep > 1) {
          if (this.currentStep === 6) {
            this.currentStep = 3;
          } else if (this.currentStep === 4) {
            this.currentStep = 3;
          } else if (this.currentStep === 5) {
            this.currentStep = 9;
          } else if (this.currentStep === 10) {
            this.currentStep = 9;
          } else if (this.currentStep === 9) {
            if (this.propertySize === '<6marla') {
              this.currentStep = 4;
            } else {
              this.currentStep = 7;
            }
          } else {
            this.currentStep--;
          }
        } else if (this.currentStep === 1) {
          this.currentStep = 0;
        }
      }

      this.updateForm();
      this.updateProgressBar();
      this.saveState();
    },

    updateForm() {
      document.querySelectorAll('.form-step').forEach(step => {
        step.classList.remove('active');
      });

      if (this.currentStep === 7) {
        document.getElementById('geyser-count').textContent = this.additionalCosts.geyserCount;
        this.updateGeyserDisplay();
      }

      const stepEl = document.getElementById(`step${this.currentStep}`);
      if (stepEl) {
        stepEl.classList.add('active');
        // Reset scroll position to top so new step content is fully visible
        window.scrollTo(0, 0);
      } else {
        console.warn('Step element not found. Resetting to step 0.');
        this.currentStep = 0;
        this.updateForm();
        return;
      }

      const isCommercialStep = this.currentStep >= 11 && this.currentStep <= 14;
      const isResidentialFinalStep = this.currentStep === 5 || this.currentStep === 10;

      document.getElementById('back-btn').classList.toggle('hidden', this.currentStep === 0);

      document.getElementById('next-btn').classList.toggle('hidden',
        this.currentStep === 0 ||
        (isCommercialStep ? this.currentStep === 14 : isResidentialFinalStep));

      document.getElementById('calculate-btn').classList.toggle('hidden',
        this.currentStep !== 4);
    },

    updateProgressBar() {
      let progressPercentage = 0;

      if (this.currentStep === 0) {
        progressPercentage = 0;
      }
      else if (this.isCommercial) {
        const totalSteps = 5;
        let currentStepMapped = 0;
        if (this.currentStep === 11) currentStepMapped = 1;
        else if (this.currentStep === 12) currentStepMapped = 2;
        else if (this.currentStep === 13) currentStepMapped = 3;
        else if (this.currentStep === 9) currentStepMapped = 4;
        else if (this.currentStep === 14) currentStepMapped = 5;
        
        progressPercentage = (currentStepMapped / totalSteps) * 100;
      }
      else {
        if (this.propertySize === '<6marla') {
          const totalSteps = 6;
          let currentStepMapped = 0;
          if (this.currentStep === 1) currentStepMapped = 1;
          else if (this.currentStep === 2) currentStepMapped = 2;
          else if (this.currentStep === 3) currentStepMapped = 3;
          else if (this.currentStep === 4) currentStepMapped = 4;
          else if (this.currentStep === 9) currentStepMapped = 5;
          else if (this.currentStep === 5) currentStepMapped = 6;
          
          progressPercentage = (currentStepMapped / totalSteps) * 100;
        } else {
          const totalSteps = 7;
          let currentStepMapped = 0;
          if (this.currentStep === 1) currentStepMapped = 1;
          else if (this.currentStep === 2) currentStepMapped = 2;
          else if (this.currentStep === 3) currentStepMapped = 3;
          else if (this.currentStep === 6) currentStepMapped = 4;
          else if (this.currentStep === 7) currentStepMapped = 5;
          else if (this.currentStep === 9) currentStepMapped = 6;
          else if (this.currentStep === 10) currentStepMapped = 7;
          
          progressPercentage = (currentStepMapped / totalSteps) * 100;
        }
      }

      progressPercentage = Math.min(100, Math.max(0, progressPercentage));
      document.getElementById('progress-bar').style.width = `${progressPercentage}%`;
      document.getElementById('progress-percentage').textContent = `${Math.round(progressPercentage)}%`;
    },

    saveState() {
      const stateToSave = {
        currentStep: this.currentStep,
        isCommercial: this.isCommercial,
        constructionType: this.constructionType,
        city: this.city,
        cityValue: this.city === 'other' ? document.getElementById('other-city-input').value : '',
        propertySize: this.propertySize,
        propertySizeValue: this.propertySize === 'other' ? document.getElementById('other-size-input').value : '',
        selectedPackage: this.selectedPackage,
        commercialType: this.commercialType,
        commercialCity: this.commercialCity,
        commercialCityValue: this.commercialCity === 'other'
          ? document.getElementById('other-commercial-city-input').value
          : '',
        commercialSize: this.commercialSize,
        commercialSizeValue: this.commercialSize === 'other'
          ? document.getElementById('other-commercial-size-input').value
          : '',
        commercialEstimate: this.currentEstimate,
        roomCounts: this.roomCounts,
        additionalCosts: this.additionalCosts,
        currentEstimate: this.currentEstimate
      };

      localStorage.setItem('constructionFormState', JSON.stringify(stateToSave));
      this.updateSlugs();
    },

    calculateCommercialEstimate() {
      let basePrice = 0;

      if (this.commercialSize in this.commercialPrices) {
        basePrice = this.commercialPrices[this.commercialSize];
      } else if (this.commercialSize === 'other') {
        const customSize = parseInt(document.getElementById('other-commercial-size-input').value) || 0;
        basePrice = customSize * 75; // Calibrated flat rate of Rs. 75 per Sq.ft
      }

      this.currentEstimate = basePrice;
      localStorage.setItem('commercialEstimatedCost', this.currentEstimate);
      this.saveState();
      this.updateCommercialEstimateDisplay();
    },
    
    updateCommercialProgressBar() {
      const totalSteps = 4;
      const currentProgressStep = this.currentStep - 10;
      const progressPercentage = ((currentProgressStep - 1) / (totalSteps - 1)) * 100;
      document.getElementById('progress-bar').style.width = `${progressPercentage}%`;
      document.getElementById('progress-percentage').textContent = `${Math.round(progressPercentage)}%`;
    },

    calculateEstimate() {
      if (!this.packagePrices || Object.keys(this.packagePrices).length === 0) {
        console.warn('Package prices not yet loaded. Skipping estimate.');
        return;
      }

      const calculateDynamicRange = (price) => {
        const onePercent = price * 0.01;
        return onePercent < 5000 
          ? Math.round(onePercent / 1000) * 1000
          : Math.round(onePercent / 5000) * 5000;
      };

      if (this.propertySize === '<6marla') {
        basePrice = this.packagePrices[this.selectedPackage];
        this.currentEstimate = basePrice;
        
        document.getElementById('estimated-cost').textContent = `Rs. ${basePrice.toLocaleString()}`;
        
        const range = calculateDynamicRange(basePrice);
        document.getElementById('lower-range').textContent = (basePrice - range).toLocaleString();
        document.getElementById('higher-range').textContent = (basePrice + range).toLocaleString();
      } else {
        this.calculateRoomEstimate();
        let total = this.currentEstimate;

        // In the consolidated flow, always add upgrades if they are configured
        total += this.additionalCosts.geyserCount * this.additionalCosts.geyser;
        if (this.additionalCosts.hasWaterPump) total += this.additionalCosts.waterPump;
        if (this.additionalCosts.hasInstallation) total += this.additionalCosts.installation;

        const displayElements = {
          7: { id: 'running-estimated-cost', showRange: false },
          10: { id: 'final-cost', showRange: true }
        };

        if (displayElements[this.currentStep]) {
          const { id, showRange } = displayElements[this.currentStep];
          const targetEl = document.getElementById(id);
          if (targetEl) {
            targetEl.textContent = `Rs. ${total.toLocaleString()}`;
          }
          
          if (showRange) {
            const range = calculateDynamicRange(total);
            const lowerEl = document.getElementById('final-lower-range');
            const higherEl = document.getElementById('final-higher-range');
            if (lowerEl) lowerEl.textContent = (total - range).toLocaleString();
            if (higherEl) higherEl.textContent = (total + range).toLocaleString();
          }
        }
      }
    },

    calculateRoomEstimate() {
      let total = 0;

      for (const room in this.roomCounts) {
        const roomPrice = this.roomPrices[room] || 0;
        const roomCount = this.roomCounts[room] || 0;
        total += roomCount * roomPrice;
      }

      if (this.propertySize in this.sizeBasePrices) {
        total += this.sizeBasePrices[this.propertySize] || 0;
      }

      this.currentEstimate = total;

      if (this.currentStep === 6) {
        document.getElementById('room-estimated-cost').textContent = `Rs. ${total.toLocaleString()}`;
      }
    },

    updateRoomCount(room, change) {
      let newValue = this.roomCounts[room] + change;
      newValue = Math.max(0, newValue);

      this.roomCounts[room] = newValue;
      document.getElementById(`${room}-value`).textContent = newValue;
      this.calculateRoomEstimate();
      this.saveState();
    },
    
    updateGeyserCount(change) {
      let currentCount = this.additionalCosts.geyserCount || 0;
      let newValue = currentCount + change;
      newValue = Math.max(0, newValue);

      this.additionalCosts.geyserCount = newValue;
      document.getElementById('geyser-count').textContent = newValue;
      this.updateGeyserDisplay();
      this.calculateEstimate();
      this.saveState();
    },

    updateGeyserDisplay() {
      const count = this.additionalCosts.geyserCount || 0;
      const geyserCost = count * this.additionalCosts.geyser;
      const total = this.currentEstimate + geyserCost;

      const geyserEstEl = document.getElementById('geyser-estimated-cost');
      if (geyserEstEl) {
        geyserEstEl.textContent = `Rs. ${total.toLocaleString()}`;
      }
    },

    setWaterPump(hasPump) {
      this.additionalCosts.hasWaterPump = hasPump;
      const pumpElements = document.querySelectorAll('#step7 #water-pump-toggles .yes-no-btn');
      pumpElements.forEach(el => el.classList.remove('selected'));

      const yesBtn = document.querySelector('#step7 #water-pump-toggles .yes-no-btn[data-choice="yes"]');
      const noBtn = document.querySelector('#step7 #water-pump-toggles .yes-no-btn[data-choice="no"]');
      if (hasPump && yesBtn) yesBtn.classList.add('selected');
      else if (!hasPump && noBtn) noBtn.classList.add('selected');

      this.calculateEstimate();
      this.saveState();
    },

    setInstallation(hasInstall) {
      this.additionalCosts.hasInstallation = hasInstall;
      const installElements = document.querySelectorAll('#step7 #installation-toggles .yes-no-btn');
      installElements.forEach(el => el.classList.remove('selected'));

      const yesBtn = document.querySelector('#step7 #installation-toggles .yes-no-btn[data-choice="yes"]');
      const noBtn = document.querySelector('#step7 #installation-toggles .yes-no-btn[data-choice="no"]');
      if (hasInstall && yesBtn) yesBtn.classList.add('selected');
      else if (!hasInstall && noBtn) noBtn.classList.add('selected');

      this.calculateEstimate();
      this.saveState();
    }
  };

  $.ajax({
    url: '/prices',
    method: 'GET',
    success: function (data) {
      if (data) {
        formState.updatePrices(data);
        if (formState.currentStep >= 5) {
          formState.calculateEstimate();
        }
        if (formState.currentStep >= 6) {
          formState.calculateRoomEstimate();
        }

        if (formState.currentStep > 0) {
          formState.calculateEstimate();
          formState.calculateRoomEstimate();
        }
      }
    },
    error: function (xhr, status, error) {
      console.error('Error fetching prices:', error);
      formState.updatePrices({
        commercialPrices: {},
        roomPrices: {},
        packagePrices: {},
        additionalCosts: {}
      });
    }
  });

  // WhatsApp Share Functionality
  function buildWhatsAppMessage() {
    const state = formState;
    let message = "*Construction Estimate Summary*\n\n";

    if (state.isCommercial) {
      message += "*Type:* Commercial\n";
      if (state.commercialType) {
        const type = state.commercialType.replace(/-/g, ' ');
        message += `*Project:* ${type}\n`;
      }
      if (state.commercialCity) {
        let city = state.commercialCity;
        if (city === 'other') {
          city = document.getElementById('other-commercial-city-input')?.value || 'your city';
        }
        message += `*City:* ${city}\n`;
      }
      if (state.commercialSize) {
        let size = state.commercialSize;
        if (size === 'other') {
          size = document.getElementById('other-commercial-size-input')?.value || 'your size';
        } else {
          size += ' sq.ft';
        }
        message += `*Size:* ${size}\n`;
      }
    } else {
      message += "*Type:* Residential\n";
      if (state.constructionType) {
        message += `*Project:* ${state.constructionType.replace(/-/g, ' ')}\n`;
      }
      if (state.city) {
        let city = state.city;
        if (city === 'other') {
          city = document.getElementById('other-city-input')?.value || 'your city';
        }
        message += `*City:* ${city}\n`;
      }
      if (state.propertySize) {
        let size = state.propertySize;
        if (size === 'other') {
          size = document.getElementById('other-size-input')?.value || 'your size';
        }
        message += `*Size:* ${size}\n`;
      }

      if (state.propertySize === '<6marla' && state.selectedPackage) {
        message += `*Package:* ${state.selectedPackage}\n`;
      }

      if (state.propertySize && state.propertySize !== '<6marla') {
        const rc = state.roomCounts;
        const roomParts = [];
        if (rc.bedroom) roomParts.push(`${rc.bedroom} Bed`);
        if (rc.bathroom) roomParts.push(`${rc.bathroom} Bath`);
        if (rc.drawing) roomParts.push(`${rc.drawing} Drawing`);
        if (rc.kitchen) roomParts.push(`${rc.kitchen} Kitchen`);
        if (rc.laundry) roomParts.push(`${rc.laundry} Laundry`);
        if (roomParts.length) {
          message += `*Rooms:* ${roomParts.join(', ')}\n`;
        }
      }
    }

    if (state.additionalCosts.geyserCount > 0) {
      message += `*Geysers:* ${state.additionalCosts.geyserCount}\n`;
    }
    if (state.additionalCosts.hasWaterPump) {
      message += `*Water Pump:* Yes\n`;
    }
    if (state.additionalCosts.hasInstallation) {
      message += `*Installation:* Yes\n`;
    }

    let finalCost = 0;
    let lowerRange = 0;
    let higherRange = 0;

    if (state.isCommercial) {
      finalCost = state.currentEstimate;
      const range = Math.round(finalCost * 0.01 / 1000) * 1000;
      lowerRange = finalCost - range;
      higherRange = finalCost + range;
    } else if (state.propertySize === '<6marla') {
      finalCost = state.currentEstimate;
      const range = (finalCost * 0.01 < 5000) 
        ? Math.round(finalCost * 0.01 / 1000) * 1000
        : Math.round(finalCost * 0.01 / 5000) * 5000;
      lowerRange = finalCost - range;
      higherRange = finalCost + range;
    } else {
      finalCost = state.currentEstimate;
      const range = Math.round(finalCost * 0.01 / 1000) * 1000;
      lowerRange = finalCost - range;
      higherRange = finalCost + range;
    }

    message += `*Total Estimate:* Rs. ${finalCost.toLocaleString()}\n`;
    message += `   (Range: Rs. ${lowerRange.toLocaleString()} – Rs. ${higherRange.toLocaleString()})\n\n`;
    message += `_Get in touch with us for more details!_`;

    return encodeURIComponent(message);
  }

  // Reset buttons with SweetAlert confirmation
  document.getElementById('reset-btn').addEventListener('click', async () => {
    const confirmed = await showSwalConfirm('This will clear all your selections and start over. Proceed?');
    if (confirmed) {
      formState.reset();
      showSwalSuccess('Form has been reset successfully!');
    }
  });
  
  document.getElementById('reset-btn-commercial').addEventListener('click', async () => {
    const confirmed = await showSwalConfirm('This will clear all your selections and start over. Proceed?');
    if (confirmed) {
      formState.reset();
      showSwalSuccess('Form has been reset successfully!');
    }
  });

  // Initialize form
  formState.init();

  // WhatsApp buttons
  document.querySelectorAll('.whatsapp-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      try {
        const message = buildWhatsAppMessage();
        const phoneNumber = whatsappNumber; 
        const whatsappUrl = `https://wa.me/${phoneNumber}?text=${message}`;
        window.open(whatsappUrl, '_blank');
      } catch (error) {
        console.error("WhatsApp share error:", error);
        showSwalError("Could not open WhatsApp. Please try again.");
      }
    });
  });

  // Step 1: Construction Type - FIXED: Now validates and moves to next step properly
  document.querySelectorAll('#step1 .option').forEach(option => {
    option.addEventListener('click', function () {
      document.querySelectorAll('#step1 .option').forEach(opt => {
        opt.classList.remove('selected');
      });
      this.classList.add('selected');
      formState.constructionType = this.getAttribute('data-value');
      formState.saveState();
      // Now move to next step only after selection is made
      formState.nextStep();
    });
  });

  // Step 2: City Selection
  document.querySelectorAll('#step2 .option').forEach(option => {
    option.addEventListener('click', function () {
      document.querySelectorAll('#step2 .option').forEach(opt => {
        opt.classList.remove('selected');
      });
      this.classList.add('selected');

      if (this.id === 'other-city') {
        document.getElementById('other-city-input').style.display = 'block';
        formState.city = 'other';
      } else {
        document.getElementById('other-city-input').style.display = 'none';
        formState.city = this.getAttribute('data-value');
        formState.saveState();
        formState.nextStep(); // Auto-advance on predefined city selection
      }
      formState.saveState();
    });
  });

  document.getElementById('other-city-input').addEventListener('input', function () {
    formState.city = 'other';
    formState.saveState();
  });

  // Step 3: Property Size
  document.querySelectorAll('#step3 .option').forEach(option => {
    option.addEventListener('click', function () {
      document.querySelectorAll('#step3 .option').forEach(opt => {
        opt.classList.remove('selected');
      });
      this.classList.add('selected');

      if (this.id === 'other-size') {
        document.getElementById('other-size-input').style.display = 'block';
        formState.propertySize = 'other';
      } else {
        document.getElementById('other-size-input').style.display = 'none';
        formState.propertySize = this.getAttribute('data-value');
        formState.saveState();
        formState.nextStep(); // Auto-advance on predefined size selection
      }

      formState.saveState();
    });
  });

  document.getElementById('other-size-input').addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, ''); // Sanitization: strip non-digit characters
    formState.propertySize = 'other';
    formState.saveState();
  });

  // Step 4: Package Selection
  document.querySelectorAll('#step4 .option').forEach(option => {
    option.addEventListener('click', function () {
      document.querySelectorAll('#step4 .option').forEach(opt => {
        opt.classList.remove('selected');
      });
      this.classList.add('selected');
      formState.selectedPackage = this.getAttribute('data-value');
      formState.saveState();
      formState.calculateEstimate();
      formState.nextStep(); // Auto-advance directly to Results
    });
  });

  // Room counter buttons
  document.querySelectorAll('.counter-btn').forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      const room = this.getAttribute('data-room');
      const isPlus = this.classList.contains('plus');
      formState.updateRoomCount(room, isPlus ? 1 : -1);
    });
  });

  // Geyser counter buttons
  document.getElementById('add-geyser').addEventListener('click', function (e) {
    e.preventDefault();
    formState.updateGeyserCount(1);
  });

  document.getElementById('remove-geyser').addEventListener('click', function (e) {
    e.preventDefault();
    formState.updateGeyserCount(-1);
  });

  // Water pump options
  document.querySelectorAll('#step7 #water-pump-toggles .yes-no-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const choice = this.getAttribute('data-choice');
      formState.setWaterPump(choice === 'yes');
    });
  });

  // Installation options
  document.querySelectorAll('#step7 #installation-toggles .yes-no-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const choice = this.getAttribute('data-choice');
      formState.setInstallation(choice === 'yes');
    });
  });

  // Step 0: Start (Residential vs Commercial)
  document.querySelectorAll('#step0 .option').forEach(option => {
    option.addEventListener('click', function () {
      document.querySelectorAll('#step0 .option').forEach(opt => {
        opt.classList.remove('selected');
      });
      this.classList.add('selected');

      formState.isCommercial = this.getAttribute('data-value') === 'commercial';
      if (formState.isCommercial) {
        formState.currentStep = 11;
      } else {
        formState.currentStep = 1;
      }
      formState.updateForm();
      formState.updateProgressBar();
      formState.saveState();
    });
  });

  // Step 11: Commercial Type
  document.querySelectorAll('#step11 .option').forEach(option => {
    option.addEventListener('click', function () {
      document.querySelectorAll('#step11 .option').forEach(opt => {
        opt.classList.remove('selected');
      });
      this.classList.add('selected');
      formState.commercialType = this.getAttribute('data-value');
      formState.saveState();
      formState.nextStep();
    });
  });

  // Step 12: Commercial City
  document.querySelectorAll('#step12 .option').forEach(option => {
    option.addEventListener('click', function () {
      document.querySelectorAll('#step12 .option').forEach(opt => {
        opt.classList.remove('selected');
      });
      this.classList.add('selected');

      formState.commercialCity = this.getAttribute('data-value');
      if (this.id === 'other-commercial-city') {
        document.getElementById('other-commercial-city-input').style.display = 'block';
      } else {
        document.getElementById('other-commercial-city-input').style.display = 'none';
        formState.saveState();
        formState.updateSlugs();
        formState.nextStep(); // Auto-advance on predefined commercial city
      }
      formState.saveState();
      formState.updateSlugs();
    });
  });

  // Step 13: Commercial Size
  document.querySelectorAll('#step13 .option').forEach(option => {
    option.addEventListener('click', function () {
      document.querySelectorAll('#step13 .option').forEach(opt => {
        opt.classList.remove('selected');
      });
      this.classList.add('selected');
      formState.commercialSize = this.getAttribute('data-value');
      if (this.id === 'other-commercial-size') {
        document.getElementById('other-commercial-size-input').style.display = 'block';
      } else {
        document.getElementById('other-commercial-size-input').style.display = 'none';
        formState.calculateCommercialEstimate();
        formState.nextStep(); // Auto-advance on predefined commercial size
      }
      formState.saveState();
    });
  });

  document.getElementById('other-commercial-city-input').addEventListener('input', function () {
    formState.commercialCity = 'other';
    formState.calculateCommercialEstimate();
    formState.saveState();
  });

  document.getElementById('other-commercial-size-input').addEventListener('input', function () {
    formState.commercialSize = 'other';
    formState.calculateCommercialEstimate();
    formState.saveState();
  });
  
  // Navigation buttons
  document.getElementById('back-btn').addEventListener('click', function () {
    formState.prevStep();
  });

  document.getElementById('next-btn').addEventListener('click', function () {
    const currentStep = formState.currentStep;
    
    // Validate Step 1
    if (currentStep === 1 && !formState.constructionType) {
      showSwalError('Please select a construction type');
      return;
    }
    
    // Validate Step 2
    if (currentStep === 2) {
      if (!formState.city) {
        showSwalError('Please select a city or enter your city name');
        return;
      }
      if (formState.city === 'other' && !document.getElementById('other-city-input').value.trim()) {
        showSwalError('Please enter your city name');
        return;
      }
    }
    
    // Validate Step 3
    if (currentStep === 3) {
      if (!formState.propertySize) {
        showSwalError('Please select a property size or enter your size');
        return;
      }
      if (formState.propertySize === 'other' && !document.getElementById('other-size-input').value.trim()) {
        showSwalError('Please enter your property size');
        return;
      }
    }
    
    // Validate Step 4 (Package)
    if (currentStep === 4 && formState.propertySize === '<6marla' && !formState.selectedPackage) {
      showSwalError('Please select a package');
      return;
    }
    
    // Commercial validation
    if (currentStep === 13) {
      if (!formState.commercialSize) {
        showSwalError('Please select a property size or enter your size');
        return;
      }
      if (formState.commercialSize === 'other') {
        const inputEl = document.getElementById('other-commercial-size-input');
        const sanitizedVal = inputEl.value.replace(/\D/g, '');
        inputEl.value = sanitizedVal;
        if (!sanitizedVal) {
          showSwalError('Please enter a valid property size in Sq.ft');
          return;
        }
      }
      formState.calculateCommercialEstimate();
    }

    formState.nextStep();
  });

  // Calculate button (for package selection)
  document.getElementById('calculate-btn').addEventListener('click', function () {
    if (formState.propertySize === '<6marla' && !formState.selectedPackage) {
      showSwalError('Please select a package');
      return;
    }
    formState.nextStep();
  });

  // AJAX submission function for EMS calculator
  function submitEmsEstimate() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    
    let finalEstimate = formState.currentEstimate;
    if (!formState.isCommercial && formState.propertySize !== '<6marla') {
      finalEstimate += (formState.additionalCosts.geyserCount || 0) * (formState.additionalCosts.geyser || 0);
      if (formState.additionalCosts.hasWaterPump) {
        finalEstimate += (formState.additionalCosts.waterPump || 0);
      }
      if (formState.additionalCosts.hasInstallation) {
        finalEstimate += (formState.additionalCosts.installation || 0);
      }
    }

    const payload = {
      is_commercial: formState.isCommercial,
      construction_type: formState.isCommercial ? formState.commercialType : formState.constructionType,
      city: formState.isCommercial ? formState.commercialCity : formState.city,
      property_size: formState.isCommercial ? formState.commercialSize : formState.propertySize,
      package: (!formState.isCommercial && formState.propertySize === '<6marla') ? formState.selectedPackage : null,
      room_counts: (!formState.isCommercial && formState.propertySize !== '<6marla') ? formState.roomCounts : null,
      geyser_count: (!formState.isCommercial && formState.propertySize !== '<6marla') ? formState.additionalCosts.geyserCount : 0,
      has_water_pump: (!formState.isCommercial && formState.propertySize !== '<6marla') ? formState.additionalCosts.hasWaterPump : false,
      has_installation: (!formState.isCommercial && formState.propertySize !== '<6marla') ? formState.additionalCosts.hasInstallation : false,
      estimated_cost: finalEstimate,
      name: document.getElementById('ems-name')?.value || '',
      email: document.getElementById('ems-email')?.value || '',
      phone: document.getElementById('ems-phone')?.value || ''
    };

    if (payload.city === 'other') {
      const customCityId = formState.isCommercial ? 'other-commercial-city-input' : 'other-city-input';
      payload.city = document.getElementById(customCityId)?.value || 'other';
    }
    if (payload.property_size === 'other') {
      const customSizeId = formState.isCommercial ? 'other-commercial-size-input' : 'other-size-input';
      payload.property_size = document.getElementById(customSizeId)?.value || 'other';
    }

    fetch('/calculator/submit', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
      console.log('EMS Submission logged:', data);
    })
    .catch(err => console.warn('EMS Submission error:', err));
  }

  // Lead capture contact details validation
  function validateContactDetails() {
    const name = document.getElementById('ems-name').value.trim();
    const email = document.getElementById('ems-email').value.trim();
    
    if (!name) {
      showSwalError('Please enter your name.');
      return false;
    }
    
    if (!email) {
      showSwalError('Please enter your email address.');
      return false;
    }
    
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      showSwalError('Please enter a valid email address.');
      return false;
    }
    
    return true;
  }

  // Prevent default form submit on Enter key and trigger next step instead
  document.querySelectorAll('#constructionForm input').forEach(input => {
    input.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.keyCode === 13) {
        e.preventDefault();
        formState.nextStep();
      }
    });
  });
});


