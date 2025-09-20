document.addEventListener("DOMContentLoaded", () => {
    // Header scroll effect
    const header = document.querySelector("header")
  
    function handleHeaderScroll() {
      header.classList.toggle("scrolled", window.scrollY > 50)
    }
    window.addEventListener("scroll", handleHeaderScroll)
    handleHeaderScroll() // Initialize on load
  
    // Slideshow functionality
    let slideIndex = 0
    const slides = document.getElementsByClassName("mySlides")
    const dots = document.getElementsByClassName("dot")
  
    function showSlides() {
      for (let i = 0; i < slides.length; i++) {
        slides[i].style.display = "none"
        dots[i]?.classList.remove("active")
      }
  
      slideIndex = slideIndex + 1 > slides.length ? 1 : slideIndex + 1
  
      if (slides[slideIndex - 1]) {
        slides[slideIndex - 1].style.display = "block"
        dots[slideIndex - 1]?.classList.add("active")
      }
  
      if (slides.length > 0) {
        setTimeout(showSlides, 5000) // Change image every 5 seconds
      }
    }
    showSlides()
  
    // Mobile menu system - Redesigned to match the screenshots
    const hamburgerMenu = document.querySelector(".hamburger-menu")
    const mobileMenu = document.querySelector(".mobile-menu")
    const mobileMenuOverlay = document.querySelector(".mobile-menu-overlay")
    const dropdownToggles = document.querySelectorAll(".mobile-menu .dropdown-toggle")
    const desktopDropdowns = document.querySelectorAll(".dropdown")
  
    function toggleMobileMenu() {
      hamburgerMenu.classList.toggle("active")
      mobileMenu.classList.toggle("active")
      mobileMenuOverlay.classList.toggle("active")
      document.body.style.overflow = mobileMenu.classList.contains("active") ? "hidden" : ""
    }
  
    // Hamburger menu toggle with keyboard accessibility
    if (hamburgerMenu && mobileMenu) {
      hamburgerMenu.addEventListener("click", toggleMobileMenu)
      hamburgerMenu.addEventListener("keydown", (e) => {
        if (e.key === "Enter" || e.key === " ") {
          e.preventDefault()
          toggleMobileMenu()
        }
      })
      mobileMenuOverlay.addEventListener("click", toggleMobileMenu)
    }
  
    // Mobile dropdown toggle - Improved to match screenshots
    dropdownToggles.forEach((toggle) => {
      toggle.addEventListener("click", function (e) {
        e.stopPropagation() // Prevent event bubbling
  
        // Close other dropdowns first
        dropdownToggles.forEach((otherToggle) => {
          if (otherToggle !== toggle) {
            otherToggle.classList.remove("active")
            const otherContent = otherToggle.nextElementSibling
            otherContent.classList.remove("active")
          }
        })
  
        // Toggle current dropdown
        this.classList.toggle("active")
        const dropdownContent = this.nextElementSibling
        dropdownContent.classList.toggle("active")
      })
    })
  
    // Desktop dropdown handling for smaller screens
    function handleDesktopDropdowns() {
      if (window.innerWidth <= 992) {
        desktopDropdowns.forEach((dropdown) => {
          const link = dropdown.querySelector(".li1")
          const content = dropdown.querySelector(".dropdown-content")
  
          if (link && content) {
            link.addEventListener("click", function (e) {
              e.preventDefault()
              this.classList.toggle("active")
              content.classList.toggle("active")
  
              // Close other dropdowns
              desktopDropdowns.forEach((otherDropdown) => {
                if (otherDropdown !== dropdown) {
                  const otherContent = otherDropdown.querySelector(".dropdown-content")
                  const otherLink = otherDropdown.querySelector(".li1")
                  otherContent?.classList.remove("active")
                  otherLink?.classList.remove("active")
                }
              })
            })
          }
        })
      }
    }
    handleDesktopDropdowns()
  
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
      anchor.addEventListener("click", function (e) {
        const target = document.querySelector(this.getAttribute("href"))
        if (target) {
          e.preventDefault()
          target.scrollIntoView({
            behavior: "smooth",
          })
  
          // Close mobile menu if open
          if (mobileMenu?.classList.contains("active")) {
            toggleMobileMenu()
          }
        }
      })
    })
  
    // Animation on scroll
    function animateOnScroll() {
      const elements = document.querySelectorAll(".category-card, .feature, .newsletter-container")
      const windowHeight = window.innerHeight
  
      elements.forEach((element) => {
        const elementPosition = element.getBoundingClientRect().top
  
        if (elementPosition < windowHeight - 100) {
          element.classList.add("animated")
        }
      })
    }
  
    window.addEventListener("scroll", animateOnScroll)
    animateOnScroll() // Initialize on load
  
    // Close mobile menu on window resize if screen becomes larger
    window.addEventListener("resize", () => {
      if (window.innerWidth > 992 && mobileMenu?.classList.contains("active")) {
        toggleMobileMenu()
      }
      handleDesktopDropdowns() // Re-evaluate dropdown handlers on resize
    })
  
    // Add close button functionality
    const closeButton = document.querySelector(".close-mobile-menu")
    if (closeButton) {
      closeButton.addEventListener("click", () => {
        document.querySelector(".hamburger-menu").classList.remove("active")
        document.querySelector(".mobile-menu").classList.remove("active")
        document.querySelector(".mobile-menu-overlay").classList.remove("active")
        document.body.style.overflow = ""
      })
    }
  })
  
  