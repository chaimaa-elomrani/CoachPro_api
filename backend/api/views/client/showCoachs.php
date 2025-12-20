<?php
require_once 'C:\laragon\www\CoachPro_api\backend\api\Controllers\client\coachsController.php';

// Get all coaches
$result = showAll($pdo);
$coaches = $result['success'] ? $result['coaches'] : [];
$coachCount = count($coaches);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Find Coaches - CoachHub</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">
  
  <!-- Navigation -->
  <nav class="fixed top-0 w-full bg-white/95 backdrop-blur-sm border-b border-gray-200 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <a href="index.html" class="flex items-center space-x-2">
          <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center">
            <span class="text-white font-bold text-xl">C</span>
          </div>
          <span class="text-xl font-bold text-gray-900">CoachHub</span>
        </a>
        
        <div class="hidden md:flex items-center space-x-8">
          <a href="index.html" class="text-gray-600 hover:text-gray-900">Home</a>
          <a href="coaches.php" class="text-gray-900 font-medium">Find Coaches</a>
          <a href="#" class="text-gray-600 hover:text-gray-900">How It Works</a>
          <a href="#" class="text-gray-600 hover:text-gray-900">About</a>
        </div>
        
        <div class="flex items-center space-x-4">
          <?php if (isset($_SESSION['user_id'])): ?>
            <span class="text-gray-700">Hello, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
            <a href="../Controllers/auth.php?action=logout" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium">Logout</a>
          <?php else: ?>
            <a href="auth/login.php" class="text-gray-700 hover:text-gray-900 font-medium">Login</a>
            <a href="auth/signup.php" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium">Sign Up</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>
  
  <!-- Page Header -->
  <div class="pt-24 pb-8 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h1 class="text-3xl font-bold text-gray-900 mb-2">Coaches</h1>
      <p class="text-gray-600"><?php echo $coachCount; ?> available coaches</p>
    </div>
  </div>
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col lg:flex-row gap-8">
      
      <!-- Filters Sidebar -->
      <aside class="lg:w-64 space-y-6">
        <div class="space-y-6">
          <h3 class="font-bold text-gray-900 text-sm uppercase tracking-wide">Filters</h3>
          
          <!-- Sport Filter -->
          <div>
            <label class="block text-sm font-medium text-gray-900 mb-3">Sport</label>
            <div class="space-y-2">
              <label class="flex items-center cursor-pointer">
                <input type="checkbox" class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500" value="football">
                <span class="ml-3 text-sm text-gray-700">Football</span>
              </label>
              <label class="flex items-center cursor-pointer">
                <input type="checkbox" class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500" value="tennis">
                <span class="ml-3 text-sm text-gray-700">Tennis</span>
              </label>
              <label class="flex items-center cursor-pointer">
                <input type="checkbox" class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500" value="natation">
                <span class="ml-3 text-sm text-gray-700">Swimming</span>
              </label>
              <label class="flex items-center cursor-pointer">
                <input type="checkbox" class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500" value="basketball">
                <span class="ml-3 text-sm text-gray-700">Basketball</span>
              </label>
              <label class="flex items-center cursor-pointer">
                <input type="checkbox" class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500" value="yoga">
                <span class="ml-3 text-sm text-gray-700">Yoga</span>
              </label>
              <label class="flex items-center cursor-pointer">
                <input type="checkbox" class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500" value="athletisme">
                <span class="ml-3 text-sm text-gray-700">Athletics</span>
              </label>
            </div>
          </div>
          
          <div class="border-t border-gray-200"></div>
          
          <!-- Rating Filter -->
          <div>
            <label class="block text-sm font-medium text-gray-900 mb-3">Rating</label>
            <div class="space-y-2">
              <label class="flex items-center cursor-pointer">
                <input type="checkbox" class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500" value="5">
                <span class="ml-3 text-sm text-gray-700">5 stars</span>
              </label>
              <label class="flex items-center cursor-pointer">
                <input type="checkbox" class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500" value="4">
                <span class="ml-3 text-sm text-gray-700">4+ stars</span>
              </label>
              <label class="flex items-center cursor-pointer">
                <input type="checkbox" class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500" value="3">
                <span class="ml-3 text-sm text-gray-700">3+ stars</span>
              </label>
            </div>
          </div>
          
          <div class="border-t border-gray-200"></div>
          
          <!-- Experience Filter -->
          <div>
            <label class="block text-sm font-medium text-gray-900 mb-3">Experience</label>
            <div class="space-y-2">
              <label class="flex items-center cursor-pointer">
                <input type="checkbox" class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500" value="0-5">
                <span class="ml-3 text-sm text-gray-700">0-5 years</span>
              </label>
              <label class="flex items-center cursor-pointer">
                <input type="checkbox" class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500" value="5-10">
                <span class="ml-3 text-sm text-gray-700">5-10 years</span>
              </label>
              <label class="flex items-center cursor-pointer">
                <input type="checkbox" class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500" value="10+">
                <span class="ml-3 text-sm text-gray-700">10+ years</span>
              </label>
            </div>
          </div>
        </div>
      </aside>
      
      <!-- Coaches Grid -->
      <main class="flex-1">
        <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-200">
          <p class="text-sm text-gray-600" id="coachCount"><?php echo $coachCount; ?> coaches</p>
          <select class="text-sm px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none bg-white" id="sortSelect">
            <option value="recommended">Recommended</option>
            <option value="rating-high">Rating: High to Low</option>
            <option value="experience-high">Experience: High to Low</option>
            <option value="name">Name: A to Z</option>
          </select>
        </div>
        
        <!-- Vertical List of Coaches -->
        <div class="space-y-1" id="coachesList">
          
          <?php if (empty($coaches)): ?>
            <div class="text-center py-12">
              <p class="text-gray-500 text-lg">No coaches available at the moment.</p>
            </div>
          <?php else: ?>
            <?php foreach ($coaches as $coach): ?>
              <!-- Coach List Item -->
              <a href="coach-profile.php?id=<?php echo $coach['id']; ?>" 
                 class="coach-item flex gap-4 p-4 hover:bg-gray-50 transition-colors group"
                 data-sports='<?php echo json_encode(array_column($coach['sports'], 'name')); ?>'
                 data-rating="<?php echo $coach['avg_rating'] ?? 0; ?>"
                 data-experience="<?php echo $coach['experience']; ?>"
                 data-name="<?php echo htmlspecialchars($coach['name']); ?>">
                
                <div class="w-20 h-20 flex-shrink-0 bg-gray-200 rounded overflow-hidden">
                  <?php if ($coach['photo']): ?>
                    <img src="/CoachPro_api/backend/images/<?php echo htmlspecialchars(string: $coach['photo']); ?>" 
                         alt="<?php echo htmlspecialchars($coach['name']); ?>" 
                         class="w-full h-full object-cover">
                  <?php else: ?>
                    <img src="" alt="">
                    <div class="w-full h-full flex items-center justify-center bg-gray-300">
                      <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                      </svg>
                    </div>
                  <?php endif; ?>
                </div>
                
                <div class="flex-1 min-w-0">
                  <h3 class="font-semibold text-gray-900 mb-1 group-hover:text-red-600 transition-colors">
                    <?php echo htmlspecialchars($coach['name']); ?>
                  </h3>
                  
                  <div class="flex items-center gap-3 text-sm text-gray-600 mb-1">
                    <?php if ($coach['avg_rating']): ?>
                      <span class="flex items-center gap-1">
                        <span class="text-yellow-500">★</span>
                        <span class="font-medium text-gray-900"><?php echo $coach['avg_rating']; ?></span>
                        <span>(<?php echo $coach['total_reviews']; ?>)</span>
                      </span>
                      <span>•</span>
                    <?php endif; ?>
                    <span><?php echo $coach['experience']; ?> years exp.</span>
                  </div>
                  
                  <div class="flex items-center gap-2 flex-wrap">
                    <?php foreach (array_slice($coach['sports'], 0, 3) as $sport): ?>
                      <span class="px-2 py-0.5 bg-red-50 text-red-700 text-xs font-medium rounded uppercase">
                        <?php echo htmlspecialchars($sport['sname']); ?>
                      </span>
                    <?php endforeach; ?>
                    <?php if (count($coach['sports']) > 3): ?>
                      <span class="px-2 py-0.5 bg-gray-100 text-gray-700 text-xs font-medium rounded">
                        +<?php echo count($coach['sports']) - 3; ?> more
                      </span>
                    <?php endif; ?>
                  </div>
                </div>
                
                <div class="text-right flex-shrink-0">
                  <div class="text-sm text-gray-600"><?php echo $coach['phone']; ?></div>
                </div>
              </a>
              
              <div class="border-t border-gray-100"></div>
            <?php endforeach; ?>
          <?php endif; ?>
          
        </div>
      </main>
    </div>
  </div>
  
  <script>
    // Filter functionality
    const sportCheckboxes = document.querySelectorAll('input[type="checkbox"][value]');
    const coachItems = document.querySelectorAll('.coach-item');
    const coachCountEl = document.getElementById('coachCount');
    const sortSelect = document.getElementById('sortSelect');
    
    // Filter coaches by sport
    function filterCoaches() {
      const selectedSports = Array.from(sportCheckboxes)
        .filter(cb => cb.checked && cb.value.match(/^[a-z-]+$/))
        .map(cb => cb.value.toLowerCase());
      
      const selectedRatings = Array.from(document.querySelectorAll('input[value="3"], input[value="4"], input[value="5"]'))
        .filter(cb => cb.checked)
        .map(cb => parseInt(cb.value));
      
      const selectedExperience = Array.from(document.querySelectorAll('input[value="0-5"], input[value="5-10"], input[value="10+"]'))
        .filter(cb => cb.checked)
        .map(cb => cb.value);
      
      let visibleCount = 0;
      
      coachItems.forEach(item => {
        const coachSports = JSON.parse(item.dataset.sports).map(s => s.toLowerCase());
        const coachRating = parseFloat(item.dataset.rating);
        const coachExperience = parseInt(item.dataset.experience);
        
        let showCoach = true;
        
        // Filter by sport
        if (selectedSports.length > 0) {
          showCoach = selectedSports.some(sport => coachSports.includes(sport));
        }
        
        // Filter by rating
        if (showCoach && selectedRatings.length > 0) {
          const minRating = Math.min(...selectedRatings);
          showCoach = coachRating >= minRating;
        }
        
        // Filter by experience
        if (showCoach && selectedExperience.length > 0) {
          showCoach = selectedExperience.some(range => {
            if (range === '0-5') return coachExperience <= 5;
            if (range === '5-10') return coachExperience > 5 && coachExperience <= 10;
            if (range === '10+') return coachExperience > 10;
            return false;
          });
        }
        
        if (showCoach) {
          item.style.display = 'flex';
          item.nextElementSibling.style.display = 'block';
          visibleCount++;
        } else {
          item.style.display = 'none';
          item.nextElementSibling.style.display = 'none';
        }
      });
      
      coachCountEl.textContent = `${visibleCount} coaches`;
    }
    
    // Sort coaches
    function sortCoaches() {
      const sortValue = sortSelect.value;
      const coachesArray = Array.from(coachItems);
      const parent = coachItems[0].parentElement;
      
      coachesArray.sort((a, b) => {
        switch(sortValue) {
          case 'rating-high':
            return parseFloat(b.dataset.rating) - parseFloat(a.dataset.rating);
          case 'experience-high':
            return parseInt(b.dataset.experience) - parseInt(a.dataset.experience);
          case 'name':
            return a.dataset.name.localeCompare(b.dataset.name);
          default:
            return 0;
        }
      });
      
      // Re-append in sorted order
      coachesArray.forEach(item => {
        const separator = item.nextElementSibling;
        parent.appendChild(item);
        parent.appendChild(separator);
      });
    }
    
    // Add event listeners
    document.querySelectorAll('input[type="checkbox"]').forEach(cb => {
      cb.addEventListener('change', filterCoaches);
    });
    
    sortSelect.addEventListener('change', sortCoaches);
  </script>
  
</body>
</html>