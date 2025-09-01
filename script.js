// API Configuration for mwealegendfc.com
const API_BASE_URL = 'https://mwealegendfc.com/api';

// Tailwind CSS Configuration
tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: { primary: "#C83C2D", secondary: "#FDB913" },
      borderRadius: {
        none: "0px",
        sm: "4px",
        DEFAULT: "8px",
        md: "12px",
        lg: "16px",
        xl: "20px",
        "2xl": "24px",
        "3xl": "32px",
        full: "9999px",
        button: "8px",
      },
    },
  },
};

// Countdown Timer Functionality - Resets every Saturday at 10 AM
document.addEventListener("DOMContentLoaded", function () {
  function getNextSaturday10AM() {
    const now = new Date();
    const nextSaturday = new Date();
    
    // Calculate days until next Saturday (6 = Saturday)
    const daysUntilSaturday = (6 - now.getDay() + 7) % 7;
    
    // If today is Saturday and it's before 10 AM, target today at 10 AM
    if (now.getDay() === 6 && now.getHours() < 10) {
      nextSaturday.setHours(10, 0, 0, 0);
    } else {
      // Otherwise, target next Saturday at 10 AM
      nextSaturday.setDate(now.getDate() + (daysUntilSaturday || 7));
      nextSaturday.setHours(10, 0, 0, 0);
    }
    
    return nextSaturday.getTime();
  }
  
  function updateCountdown() {
    const targetDate = getNextSaturday10AM();
    const now = new Date().getTime();
    const difference = targetDate - now;
    
    // If the difference is negative or very small, recalculate for next Saturday
    if (difference <= 0) {
      const newTarget = getNextSaturday10AM();
      const newDifference = newTarget - now;
      
      const days = Math.floor(newDifference / (1000 * 60 * 60 * 24));
      const hours = Math.floor(
        (newDifference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60),
      );
      const minutes = Math.floor((newDifference % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((newDifference % (1000 * 60)) / 1000);
      
      updateDisplay(days, hours, minutes, seconds);
      return;
    }
    
    const days = Math.floor(difference / (1000 * 60 * 60 * 24));
    const hours = Math.floor(
      (difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60),
    );
    const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((difference % (1000 * 60)) / 1000);
    
    updateDisplay(days, hours, minutes, seconds);
  }
  
  function updateDisplay(days, hours, minutes, seconds) {
    const daysElement = document.getElementById("days");
    const hoursElement = document.getElementById("hours");
    const minutesElement = document.getElementById("minutes");
    const secondsElement = document.getElementById("seconds");
    
    if (daysElement) daysElement.innerText = Math.max(0, days).toString().padStart(2, "0");
    if (hoursElement) hoursElement.innerText = Math.max(0, hours).toString().padStart(2, "0");
    if (minutesElement) minutesElement.innerText = Math.max(0, minutes).toString().padStart(2, "0");
    if (secondsElement) secondsElement.innerText = Math.max(0, seconds).toString().padStart(2, "0");
  }
  
  updateCountdown();
  setInterval(updateCountdown, 1000);
});

// Splash screen hide on load
window.addEventListener('load', function() {
  const splash = document.getElementById('splash-screen');
  document.body.classList.add('page-loaded');
  if (splash) {
    setTimeout(() => {
      splash.classList.add('splash-hidden');
      setTimeout(() => splash.remove(), 500);
    }, 400);
  }
});

// Dark mode toggle persistence
document.addEventListener('DOMContentLoaded', function() {
  const root = document.documentElement;
  const stored = localStorage.getItem('theme');
  if (stored === 'dark') root.classList.add('dark');

  const toggleBtn = document.getElementById('themeToggle');
  function setIcon() {
    if (!toggleBtn) return;
    toggleBtn.innerHTML = root.classList.contains('dark')
      ? '<i class="ri-moon-line text-xl"></i>'
      : '<i class="ri-sun-line text-xl"></i>';
  }
  setIcon();
  if (toggleBtn) {
    toggleBtn.addEventListener('click', function() {
      root.classList.toggle('dark');
      localStorage.setItem('theme', root.classList.contains('dark') ? 'dark' : 'light');
      setIcon();
    });
  }
});

// Back to Top Button Functionality
document.addEventListener("DOMContentLoaded", function () {
  const backToTopButton = document.getElementById("backToTop");
  
  if (backToTopButton) {
    window.addEventListener("scroll", function () {
      if (window.pageYOffset > 300) {
        backToTopButton.classList.remove("opacity-0", "invisible");
        backToTopButton.classList.add("opacity-100", "visible");
      } else {
        backToTopButton.classList.remove("opacity-100", "visible");
        backToTopButton.classList.add("opacity-0", "invisible");
      }
    });
    
    backToTopButton.addEventListener("click", function () {
      window.scrollTo({
        top: 0,
        behavior: "smooth",
      });
    });
  }
});

// Team Carousel Functionality
let currentSlide = 0;
const totalSlides = 10;

function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    updateCarousel();
}

function previousSlide() {
    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
    updateCarousel();
}

function goToSlide(slideIndex) {
    currentSlide = slideIndex;
    updateCarousel();
}

function updateCarousel() {
    const carousel = document.getElementById('teamCarousel');
    const dots = document.querySelectorAll('.carousel-dot');
    
    if (carousel) {
        carousel.style.transform = `translateX(-${currentSlide * 100}%)`;
    }
    
    // Update dots
    dots.forEach((dot, index) => {
        if (index === currentSlide) {
            dot.classList.remove('bg-gray-300');
            dot.classList.add('bg-primary');
        } else {
            dot.classList.remove('bg-primary');
            dot.classList.add('bg-gray-300');
        }
    });
}

// Auto-advance carousel every 5 seconds
setInterval(nextSlide, 5000);

// Add to Calendar functionality
function addToCalendar() {
  const matchDetails = {
    title: 'Mwea Legends FC vs Kisumu Lakeside FC',
    start: '2025-08-17T15:00:00',
    end: '2025-08-17T17:00:00',
    location: 'Gathigiriri Prisons Grounds, Kirinyaga',
    description: 'Premier League • Matchday 28 - Join us for our upcoming battle as we continue our journey in the Premier League.'
  };

  // Format for Google Calendar
  const googleCalendarUrl = `https://calendar.google.com/calendar/render?action=TEMPLATE&text=${encodeURIComponent(matchDetails.title)}&dates=${matchDetails.start.replace(/[-:]/g, '').replace('T', 'T')}Z/${matchDetails.end.replace(/[-:]/g, '').replace('T', 'T')}Z&location=${encodeURIComponent(matchDetails.location)}&details=${encodeURIComponent(matchDetails.description)}`;

  // Check if user is on mobile/has calendar app
  if (/Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
    // Try native calendar first, fallback to Google
    const icsContent = `BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Mwea Legends FC//Match Calendar//EN
BEGIN:VEVENT
UID:${Date.now()}@mwealegends.com
DTSTAMP:${new Date().toISOString().replace(/[-:]/g, '').split('.')[0]}Z
DTSTART:${matchDetails.start.replace(/[-:]/g, '').replace('T', 'T')}Z
DTEND:${matchDetails.end.replace(/[-:]/g, '').replace('T', 'T')}Z
SUMMARY:${matchDetails.title}
DESCRIPTION:${matchDetails.description}
LOCATION:${matchDetails.location}
END:VEVENT
END:VCALENDAR`;

    const blob = new Blob([icsContent], { type: 'text/calendar' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = 'mwea-legends-match.ics';
    link.click();
    URL.revokeObjectURL(url);
  } else {
    // Desktop - open Google Calendar
    window.open(googleCalendarUrl, '_blank');
  }
}

// Share Match functionality
function shareMatch() {
  const shareData = {
    title: 'Mwea Legends FC vs Kisumu Lakeside FC',
    text: 'Join us for our Premier League match! Mwea Legends FC vs Kisumu Lakeside FC on Sunday, August 17, 2025 at 15:00. Location: Gathigiriri Prisons Grounds, Kirinyaga.',
    url: window.location.href
  };

  // Check if Web Share API is supported
  if (navigator.share) {
    navigator.share(shareData)
      .then(() => console.log('Match shared successfully'))
      .catch((error) => console.log('Error sharing:', error));
  } else {
    // Fallback for browsers without Web Share API
    const shareUrl = encodeURIComponent(shareData.url);
    const shareText = encodeURIComponent(shareData.text);
    
    // Create share options modal
    const shareModal = document.createElement('div');
    shareModal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    shareModal.innerHTML = `
      <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-sm mx-4">
        <h3 class="text-lg font-bold mb-4 dark:text-white">Share Match</h3>
        <div class="space-y-3">
          <a href="https://www.facebook.com/sharer/sharer.php?u=${shareUrl}" target="_blank" 
             class="flex items-center w-full p-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            <i class="ri-facebook-fill mr-3"></i>Facebook
          </a>
          <a href="https://twitter.com/intent/tweet?text=${shareText}&url=${shareUrl}" target="_blank"
             class="flex items-center w-full p-3 bg-sky-500 text-white rounded-lg hover:bg-sky-600">
            <i class="ri-twitter-fill mr-3"></i>Twitter
          </a>
          <a href="https://wa.me/?text=${shareText}%20${shareUrl}" target="_blank"
             class="flex items-center w-full p-3 bg-green-600 text-white rounded-lg hover:bg-green-700">
            <i class="ri-whatsapp-line mr-3"></i>WhatsApp
          </a>
          <button onclick="copyToClipboard('${shareData.url}')" 
                  class="flex items-center w-full p-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
            <i class="ri-link mr-3"></i>Copy Link
          </button>
        </div>
        <button onclick="this.closest('.fixed').remove()" 
                class="mt-4 w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700">
          Cancel
        </button>
      </div>
    `;
    
    document.body.appendChild(shareModal);
  }
}

// Copy to clipboard helper
function copyToClipboard(text) {
  navigator.clipboard.writeText(text).then(() => {
    // Show success message
    const toast = document.createElement('div');
    toast.className = 'fixed bottom-4 right-4 bg-green-600 text-white px-4 py-2 rounded-lg z-50';
    toast.textContent = 'Link copied to clipboard!';
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
    
    // Close modal
    document.querySelector('.fixed.inset-0')?.remove();
  }).catch(err => {
    console.error('Failed to copy: ', err);
  });
}

// ===================================
// API INTEGRATION FUNCTIONS
// ===================================

// Load and display next match from API
async function loadNextMatch() {
    try {
        const response = await fetch(`${API_BASE_URL}/matches.php?next=1`);
        const data = await response.json();
        
        if (data.status === 'success' && data.data) {
            const match = data.data;
            
            // Update match information in the HTML
            const homeTeamElement = document.querySelector('[alt="Mwea Legends FC Logo"]')?.parentElement?.querySelector('h4');
            const awayTeamElement = document.querySelector('[alt="Kisumu Lakeside FC"]')?.parentElement?.querySelector('h4');
            const matchDateElement = document.getElementById('match-date') || document.querySelector('.countdown-container');
            const venueElement = document.querySelector('.text-gray-600.dark\\:text-gray-300');
            
            if (homeTeamElement) homeTeamElement.textContent = match.home_team;
            if (awayTeamElement) awayTeamElement.textContent = match.away_team;
            if (venueElement && venueElement.textContent.includes('Gathigiriri')) {
                venueElement.textContent = match.venue || 'Gathigiriri Prisons Grounds, Kirinyaga';
            }
            
            // Update countdown to actual match date
            if (match.match_date) {
                updateCountdownToMatchDate(new Date(match.match_date));
            }
            
            console.log('✅ Next match loaded:', match);
        } else {
            console.log('ℹ️ No upcoming matches found');
        }
    } catch (error) {
        console.error('❌ Error loading next match:', error);
        // Continue with static data as fallback
    }
}

// Update countdown to specific match date
function updateCountdownToMatchDate(matchDate) {
    const countdownInterval = setInterval(() => {
        const now = new Date().getTime();
        const difference = matchDate.getTime() - now;
        
        if (difference <= 0) {
            clearInterval(countdownInterval);
            document.getElementById('days').textContent = '00';
            document.getElementById('hours').textContent = '00';
            document.getElementById('minutes').textContent = '00';
            document.getElementById('seconds').textContent = '00';
            return;
        }
        
        const days = Math.floor(difference / (1000 * 60 * 60 * 24));
        const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((difference % (1000 * 60)) / 1000);
        
        document.getElementById('days').textContent = String(days).padStart(2, '0');
        document.getElementById('hours').textContent = String(hours).padStart(2, '0');
        document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
        document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
    }, 1000);
}

// Load and display latest news
async function loadLatestNews() {
    try {
        const response = await fetch(`${API_BASE_URL}/news.php?latest=1&limit=3`);
        const data = await response.json();
        
        if (data.status === 'success' && data.data.length > 0) {
            // Find news container (you may need to add an ID to your HTML)
            const newsContainer = document.querySelector('.news-container') || document.getElementById('news-section');
            
            if (newsContainer) {
                // Clear existing news (optional)
                // newsContainer.innerHTML = '';
                
                data.data.forEach((article, index) => {
                    const newsElement = document.createElement('div');
                    newsElement.className = 'bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow';
                    newsElement.innerHTML = `
                        <div class="flex items-start gap-4">
                            <div class="w-16 h-16 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="ri-newspaper-line text-2xl text-primary"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">${article.title}</h3>
                                <p class="text-gray-600 dark:text-gray-300 text-sm mb-3 line-clamp-2">
                                    ${article.excerpt || article.content.substring(0, 120)}...
                                </p>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-gray-500 dark:text-gray-400">
                                        ${new Date(article.published_at).toLocaleDateString()}
                                    </span>
                                    <span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded-full">
                                        ${article.category}
                                    </span>
                                </div>
                            </div>
                        </div>
                    `;
                    newsContainer.appendChild(newsElement);
                });
                
                console.log('✅ Latest news loaded:', data.data.length, 'articles');
            }
        } else {
            console.log('ℹ️ No news articles found');
        }
    } catch (error) {
        console.error('❌ Error loading news:', error);
    }
}

// Load leadership data from API
async function loadLeadership() {
    try {
        const response = await fetch(`${API_BASE_URL}/leadership.php`);
        const data = await response.json();
        
        if (data.status === 'success' && data.data) {
            console.log('✅ Leadership data loaded:', data.data);
            
            // Update club leadership section if needed
            if (data.data.club_leadership) {
                updateLeadershipSection('club_leadership', data.data.club_leadership);
            }
            
            // Update executive committee if needed
            if (data.data.executive_committee) {
                updateLeadershipSection('executive_committee', data.data.executive_committee);
            }
            
            // Update community leadership if needed
            if (data.data.community_leadership) {
                updateLeadershipSection('community_leadership', data.data.community_leadership);
            }
        }
    } catch (error) {
        console.error('❌ Error loading leadership:', error);
    }
}

// Helper function to update leadership sections
function updateLeadershipSection(category, members) {
    members.forEach(member => {
        // Find member by name or initials and update if needed
        const memberElements = document.querySelectorAll(`[alt="${member.name}"]`);
        memberElements.forEach(img => {
            if (member.photo_url) {
                img.src = member.photo_url;
            }
        });
    });
}

// Submit contact form to API
async function submitContactForm(event) {
    event.preventDefault();
    
    const form = event.target;
    const submitButton = form.querySelector('button[type="submit"]');
    const originalButtonText = submitButton.textContent;
    
    // Disable button and show loading state
    submitButton.disabled = true;
    submitButton.textContent = 'Sending...';
    
    const formData = {
        name: form.querySelector('input[placeholder="Your Name"]')?.value || form.querySelector('#name')?.value,
        email: form.querySelector('input[placeholder="Your Email"]')?.value || form.querySelector('#email')?.value,
        subject: form.querySelector('input[placeholder="Subject"]')?.value || form.querySelector('#subject')?.value,
        message: form.querySelector('textarea[placeholder="Your Message"]')?.value || form.querySelector('#message')?.value
    };
    
    try {
        const response = await fetch(`${API_BASE_URL}/contact.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });
        
        const result = await response.json();
        
        if (result.status === 'success') {
            // Show success message
            showNotification('✅ Thank you! Your message has been sent successfully.', 'success');
            form.reset();
        } else {
            showNotification('❌ Error: ' + result.message, 'error');
        }
    } catch (error) {
        console.error('❌ Contact form error:', error);
        showNotification('❌ Error submitting form. Please try again.', 'error');
    } finally {
        // Re-enable button
        submitButton.disabled = false;
        submitButton.textContent = originalButtonText;
    }
}

// Show notification helper
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-md ${
        type === 'success' ? 'bg-green-600 text-white' : 
        type === 'error' ? 'bg-red-600 text-white' : 
        'bg-blue-600 text-white'
    }`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.remove();
    }, 5000);
    
    // Click to dismiss
    notification.addEventListener('click', () => {
        notification.remove();
    });
}

// Initialize API integration when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Load dynamic data from API
    loadNextMatch();
    loadLatestNews();
    loadLeadership();
    
    // Attach contact form handler
    const contactForms = document.querySelectorAll('form');
    contactForms.forEach(form => {
        // Check if this is a contact form (has email and message fields)
        const hasEmail = form.querySelector('input[type="email"], input[placeholder*="mail"]');
        const hasMessage = form.querySelector('textarea[placeholder*="message"], textarea[placeholder*="Message"]');
        
        if (hasEmail && hasMessage) {
            form.addEventListener('submit', submitContactForm);
        }
    });
    
    console.log('🚀 API integration initialized for mwealegendfc.com');
});