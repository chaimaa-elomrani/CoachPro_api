<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Coach Profile - CoachPro</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="styles/globals.css">
</head>
<body class="bg-gray-50">
  
  <!-- Navigation -->
  <nav class="fixed top-0 w-full bg-white/95 backdrop-blur-sm border-b border-gray-200 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <a href="index.html" class="flex items-center space-x-2">
          <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center">
            <span class="text-white font-bold text-xl">C</span>
          </div>
          <span class="text-xl font-bold text-gray-900">CoachPro</span>
        </a>
        
        <div class="flex items-center space-x-4">
          <a href="login.html" class="text-gray-700 hover:text-gray-900 font-medium">Déconnexion</a>
        </div>
      </div>
    </div>
  </nav>
  
  <!-- Main Content -->
  <div class="pt-24 pb-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Créer votre profil de coach</h1>
        <p class="text-gray-600">Configurez votre profil pour que les sportifs puissent vous trouver et réserver des séances.</p>
      </div>
      
      <!-- Profile Form -->
      <form class="space-y-6" id="coachProfileForm">
        
        <!-- Profile Picture -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
          <label class="block text-sm font-medium text-gray-900 mb-4">Photo de profil</label>
          <div class="flex items-center gap-6">
            <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center" id="photoPreview">
              <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
            </div>
            <input type="file" id="photoInput" accept="image/*" class="hidden">
            <button type="button" onclick="document.getElementById('photoInput').click()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium">
              Télécharger une photo
            </button>
          </div>
        </div>
        
        <!-- Basic Information -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
          <h2 class="text-lg font-bold text-gray-900 mb-6">Informations de base</h2>
          
          <div class="space-y-4">
            
            <div>
              <label class="block text-sm font-medium text-gray-900 mb-2">Téléphone *</label>
              <input type="tel" id="phone" name="phone" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none" placeholder="+33 6 12 34 56 78">
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-900 mb-2">Biographie *</label>
              <textarea rows="4" id="bio" name="bio" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none resize-none" placeholder="Parlez de vous, de votre expérience et de votre philosophie d'entraînement..."></textarea>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-900 mb-2">Années d'expérience *</label>
              <input type="number" id="experience" name="experience" min="0" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none" placeholder="10">
            </div>
          </div>
        </div>
        
        <!-- Sports & Specializations -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
          <h2 class="text-lg font-bold text-gray-900 mb-6">Sports & Spécialisations</h2>
          
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-900 mb-3">Sports pratiqués * (sélectionnez au moins un sport)</label>
              <select name="sports" id="sports" multiple size="5" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none">
                <option value="football">Football</option>
                <option value="tennis">Tennis</option>
                <option value="natation">Natation</option>
                <option value="athletisme">Athlétisme</option>
                <option value="sports-combat">Sports de combat</option>
                <option value="preparation-physique">Préparation physique</option>
                <option value="basketball">Basketball</option>
                <option value="cyclisme">Cyclisme</option>
                <option value="yoga">Yoga</option>
              </select>
              <p class="text-sm text-gray-500 mt-2">Maintenez Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs sports</p>
            </div>
          </div>
        </div>
        
        <!-- Certifications -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
          <h2 class="text-lg font-bold text-gray-900 mb-6">Certifications</h2>
          
          <div id="certificationsContainer" class="space-y-4">
            <div class="certification-item flex gap-3">
              <input type="text" name="certifications[]" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none" placeholder="ex: BPJEPS mention Football">
              <button type="button" onclick="removeCertification(this)" class="px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
              </button>
            </div>
          </div>
          
          <button type="button" onclick="addCertification()" class="mt-4 text-red-600 hover:text-red-700 font-medium text-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Ajouter une certification
          </button>
        </div>
        
        <!-- Availability -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
          <h2 class="text-lg font-bold text-gray-900 mb-6">Disponibilités</h2>
          
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-900 mb-3">Jours disponibles *</label>
              <select name="available_days" id="available_days" multiple size="7" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none">
                <option value="monday">Lundi</option>
                <option value="tuesday">Mardi</option>
                <option value="wednesday">Mercredi</option>
                <option value="thursday">Jeudi</option>
                <option value="friday">Vendredi</option>
                <option value="saturday">Samedi</option>
                <option value="sunday">Dimanche</option>
              </select>
              <p class="text-sm text-gray-500 mt-2">Maintenez Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs jours</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">Heure de début *</label>
                <input type="time" id="start_time" name="start_time" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">Heure de fin *</label>
                <input type="time" id="end_time" name="end_time" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none">
              </div>
            </div>
          </div>
        </div>
        
        <!-- Submit Buttons -->
        <div class="flex gap-4">
          <button type="submit" class="flex-1 px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium">
            Créer mon profil
          </button>
          <button type="button" onclick="window.location.href='index.html'" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
            Annuler
          </button>
        </div>
      </form>
    </div>
  </div>
  
  <script>
    // Add certification field
    function addCertification() {
      const container = document.getElementById('certificationsContainer');
      const newItem = document.createElement('div');
      newItem.className = 'certification-item flex gap-3';
      newItem.innerHTML = `
        <input type="text" name="certifications[]" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none" placeholder="ex: BPJEPS mention Football">
        <button type="button" onclick="removeCertification(this)" class="px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg font-medium">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
          </svg>
        </button>
      `;
      container.appendChild(newItem);
    }
    
    // Remove certification field
    function removeCertification(button) {
      const items = document.querySelectorAll('.certification-item');
      if (items.length > 1) {
        button.closest('.certification-item').remove();
      }
    }
    
    // Photo preview
    document.getElementById('photoInput').addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('photoPreview').innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover rounded-full">`;
        };
        reader.readAsDataURL(file);
      }
    });
    
    // Form validation and submission
    document.getElementById('coachProfileForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Validate at least one sport is selected
      const sportsSelect = document.getElementById('sports');
      if (sportsSelect.selectedOptions.length === 0) {
        alert('Veuillez sélectionner au moins un sport');
        return;
      }
      
      // Validate at least one day is selected
      const daysSelect = document.getElementById('available_days');
      if (daysSelect.selectedOptions.length === 0) {
        alert('Veuillez sélectionner au moins un jour de disponibilité');
        return;
      }
      
      // Validate time range
      const startTime = document.getElementById('start_time').value;
      const endTime = document.getElementById('end_time').value;
      if (startTime >= endTime) {
        alert('L\'heure de fin doit être après l\'heure de début');
        return;
      }
      
      // Validate phone with regex
      const phone = document.getElementById('phone').value;
      const phoneRegex = /^(\+33|0)[1-9](\d{2}){4}$/;
      if (!phoneRegex.test(phone.replace(/\s/g, ''))) {
        alert('Veuillez entrer un numéro de téléphone valide');
        return;
      }
      
      console.log('[v0] Form validated successfully');
      alert('Profil créé avec succès!');
      // Here you would typically send the data to the server
    });
  </script>
  
</body>
</html>
