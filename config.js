/**
 * Portfolio Configuration File
 * Customize your portfolio without touching HTML
 * Just update these values and refresh your page
 */

const PortfolioConfig = {
    // Personal Information
    personal: {
        name: "John Doe",
        title: "Full Stack Developer & UI/UX Designer",
        email: "your-email@example.com",
        phone: "+1 (555) 123-4567",
        location: "San Francisco, CA",
        
        // Social Media Links
        social: {
            github: "https://github.com/johndoe",
            linkedin: "https://linkedin.com/in/johndoe",
            twitter: "https://twitter.com/johndoe",
            instagram: "https://instagram.com/johndoe",
            website: "https://johndoe.dev"
        }
    },

    // About Section
    about: {
        description: `I'm a full-stack developer with 5+ years of experience creating modern web applications. 
                     I specialize in building responsive, user-friendly interfaces with clean, efficient code.`, 
        extended: `My expertise spans from front-end technologies like React and Vue.js to back-end solutions 
                  with Node.js and PHP. I'm passionate about creating digital experiences that make a difference.`,
        image: "https://via.placeholder.com/500x400/F3F4F6/1F2937?text=Your+Photo"
    },

    // Skills Configuration
    skills: [
        {
            name: "Frontend",
            icon: "fab fa-html5",
            technologies: ["HTML5", "CSS3", "JavaScript", "React", "Vue.js", "Tailwind CSS"],
            level: 95
        },
        {
            name: "Backend",
            icon: "fas fa-server",
            technologies: ["Node.js", "PHP", "Laravel", "Express.js", "RESTful APIs"],
            level: 90
        },
        {
            name: "Database",
            icon: "fas fa-database",
            technologies: ["MySQL", "PostgreSQL", "MongoDB", "Redis"],
            level: 85
        },
        {
            name: "DevOps",
            icon: "fab fa-aws",
            technologies: ["AWS", "Docker", "Git", "CI/CD", "Nginx"],
            level: 80
        },
        {
            name: "Design",
            icon: "fas fa-palette",
            technologies: ["Figma", "Adobe XD", "UI/UX Design", "Responsive Design"],
            level: 88
        },
        {
            name: "Tools",
            icon: "fas fa-tools",
            technologies: ["VS Code", "Git", "Webpack", "npm", "Jira"],
            level: 92
        }
    ],

    // Projects Configuration
    projects: [
        {
            title: "E-Commerce Platform",
            description: "Full-stack e-commerce solution with React, Node.js, and Stripe integration.",
            image: "https://via.placeholder.com/400x250/3B82F6/FFFFFF?text=E-Commerce+Platform",
            technologies: ["React", "Node.js", "MongoDB"],
            liveUrl: "#",
            githubUrl: "#",
            featured: true
        },
        {
            title: "Task Management App",
            description: "Collaborative task management application with real-time updates.",
            image: "https://via.placeholder.com/400x250/1E40AF/FFFFFF?text=Task+Management+App",
            technologies: ["Vue.js", "Laravel", "MySQL"],
            liveUrl: "#",
            githubUrl: "#",
            featured: true
        },
        {
            title: "Weather Dashboard",
            description: "Real-time weather dashboard with location-based forecasts.",
            image: "https://via.placeholder.com/400x250/60A5FA/FFFFFF?text=Weather+Dashboard",
            technologies: ["JavaScript", "API", "Tailwind"],
            liveUrl: "#",
            githubUrl: "#",
            featured: true
        }
    ],

    // Contact Configuration
    contact: {
        formAction: "contact.php", // Change to your form handler
        successMessage: "Thank you! Your message has been sent successfully.",
        errorMessage: "Sorry, there was an error sending your message. Please try again."
    },

    // Color Configuration
    colors: {
        primary: "#3B82F6",    // Main brand color
        secondary: "#1E40AF", // Darker shade
        accent: "#60A5FA",    // Lighter shade
        background: "#F9FAFB", // Page background
        text: "#111827",      // Main text color
        textSecondary: "#6B7280" // Secondary text
    },

    // Layout Configuration
    layout: {
        showParticles: false, // Enable particle background (requires additional JS)
        darkMode: false,     // Enable dark mode toggle
        animations: true,    // Enable scroll animations
        preloadImages: true // Preload hero images for better performance
    },

    // SEO Configuration
    seo: {
        title: "John Doe - Professional Portfolio",
        description: "Professional web developer portfolio showcasing modern web applications and design",
        keywords: ["web developer", "full stack", "react", "javascript", "portfolio"],
        author: "John Doe",
        robots: "index, follow"
    },

    // Analytics
    analytics: {
        googleAnalytics: "", // Your GA tracking ID
        hotjar: "",         // Your Hotjar ID
        clarity: ""         // Microsoft Clarity ID
    }
};

// Helper function to update portfolio with config
function initializePortfolio() {
    // This function would be called to apply configurations
    // Implementation depends on your JavaScript structure
    console.log("Portfolio initialized with configuration");
}

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = PortfolioConfig;
}