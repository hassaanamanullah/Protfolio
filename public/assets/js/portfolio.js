const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

// Toggle menu on hamburger click
menuToggle.addEventListener("click", () => {
    menuToggle.classList.toggle("active");
    navLinks.classList.toggle("active");
});

// Close menu when any link is clicked
const navItems = navLinks.querySelectorAll("a");
navItems.forEach((item) => {
    item.addEventListener("click", () => {
        menuToggle.classList.remove("active");
        navLinks.classList.remove("active");
    });
});

const canvas = document.getElementById("particles");
const ctx = canvas.getContext("2d");
let particlesArray;

canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

window.addEventListener("resize", function () {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    init();
});

class Particle {
    constructor(x, y, directionX, directionY, size, color) {
        this.x = x;
        this.y = y;
        this.directionX = directionX;
        this.directionY = directionY;
        this.size = size;
        this.color = color;
    }
    draw() {
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2, false);
        ctx.fillStyle = this.color;
        ctx.fill();
    }
    update() {
        if (this.x + this.size > canvas.width || this.x - this.size < 0) {
            this.directionX = -this.directionX;
        }
        if (this.y + this.size > canvas.height || this.y - this.size < 0) {
            this.directionY = -this.directionY;
        }
        this.x += this.directionX;
        this.y += this.directionY;
        this.draw();
    }
}

function init() {
    particlesArray = [];
    let numberOfParticles = (canvas.width * canvas.height) / 9000;
    for (let i = 0; i < numberOfParticles; i++) {
        let size = Math.random() * 2 + 1;
        let x = Math.random() * (innerWidth - size * 2);
        let y = Math.random() * (innerHeight - size * 2);
        let directionX = (Math.random() - 0.5) * 1;
        let directionY = (Math.random() - 0.5) * 1;
        let color = "#00ffff";
        particlesArray.push(
            new Particle(x, y, directionX, directionY, size, color)
        );
    }
}

function connect() {
    for (let a = 0; a < particlesArray.length; a++) {
        for (let b = a; b < particlesArray.length; b++) {
            let distance =
                (particlesArray[a].x - particlesArray[b].x) ** 2 +
                (particlesArray[a].y - particlesArray[b].y) ** 2;
            if (distance < (canvas.width / 7) * (canvas.height / 7)) {
                let opacityValue = 1 - distance / 20000;
                ctx.strokeStyle = `rgba(0,255,255,${opacityValue})`;
                ctx.lineWidth = 1;
                ctx.beginPath();
                ctx.moveTo(particlesArray[a].x, particlesArray[a].y);
                ctx.lineTo(particlesArray[b].x, particlesArray[b].y);
                ctx.stroke();
            }
        }
    }
}

function animate() {
    requestAnimationFrame(animate);
    ctx.clearRect(0, 0, innerWidth, innerHeight);
    for (let i = 0; i < particlesArray.length; i++) {
        particlesArray[i].update();
    }
    connect();
}

// ---------- Replace "assets/resume.pdf" with your real resume path or remote URL ----------
const RESUME_URL = 'assets/img/Resume.pdf';
const contactBtn = document.getElementById('contactBtn');
const resumeMenu = document.getElementById('resumeMenu');
const downloadBtn = document.getElementById('downloadResume');
const viewLink = document.getElementById('viewResume');
const wrap = document.getElementById('contactWrap');

// Toggle menu
function toggleMenu(show) {
    const willShow = typeof show === 'boolean' ? show : !resumeMenu.classList.contains('show');
    resumeMenu.classList.toggle('show', willShow);
    resumeMenu.setAttribute('aria-hidden', !willShow);
    contactBtn.setAttribute('aria-expanded', String(willShow));
    if (willShow) {
        // focus first actionable item
        setTimeout(() => resumeMenu.querySelector('[role="menuitem"]').focus(), 60);
    }
}

contactBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    toggleMenu();
});

// Click outside closes menu
document.addEventListener('click', (e) => {
    if (!wrap.contains(e.target)) toggleMenu(false);
}, { capture: true });

// Keyboard accessibility
contactBtn.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowDown' || e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        toggleMenu(true);
    } else if (e.key === 'Escape') {
        toggleMenu(false);
    }
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') toggleMenu(false);
});

// Programmatic download: fetch the resume, convert to blob and download.

downloadBtn.addEventListener('click', async (e) => {
    e.stopPropagation();
    toggleMenu(false);

    // Visual feedback while downloading
    const origText = downloadBtn.innerHTML;
    downloadBtn.innerHTML = 'Preparing...';

    try {
        const res = await fetch(RESUME_URL, { cache: 'no-store' });
        if (!res.ok) throw new Error('Resume not found');

        const blob = await res.blob();
        const blobUrl = URL.createObjectURL(blob);

        const a = document.createElement('a');
        a.href = blobUrl;
        a.download = 'Resume.pdf'; // ✅ sirf filename, URL nahi
        document.body.appendChild(a);
        a.click();
        a.remove();

        URL.revokeObjectURL(blobUrl);
    } catch (err) {
        // fallback: open in new tab if fetch fails
        window.open(RESUME_URL, '_blank');
    } finally {
        downloadBtn.innerHTML = origText;
    }
});


// Improve focus trap: allow arrow navigation inside menu
resumeMenu.addEventListener('keydown', (e) => {
    const items = Array.from(resumeMenu.querySelectorAll('[role="menuitem"]'));
    const idx = items.indexOf(document.activeElement);
    if (e.key === 'ArrowDown') {
        e.preventDefault();
        items[(idx + 1) % items.length].focus();
    } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        items[(idx - 1 + items.length) % items.length].focus();
    }
});

window.addEventListener('resize', () => toggleMenu(false));


document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll(".stat-number");
    const speed = 200;
    let started = false; // prevent running twice

    const runCounter = () => {
        counters.forEach((counter) => {
            const targetText = counter.innerText;
            const target = parseInt(targetText.replace(/\D/g, ""));
            const suffix = targetText.replace(/[0-9]/g, "");
            let count = 0;

            const updateCount = () => {
                const increment = Math.ceil(target / speed);
                if (count < target) {
                    count += increment;
                    counter.innerText = count + suffix;
                    requestAnimationFrame(updateCount);
                } else {
                    counter.innerText = target + suffix;
                }
            };

            updateCount();
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting && !started) {
                    started = true;
                    runCounter();
                }
            });
        },
        {
            threshold: 0.5,
        }
    );

    document
        .querySelector(".about-stats")
        .querySelectorAll(".stat-item")
        .forEach((item) => {
            observer.observe(item);
        });
});

// Services section

function createNetworkBackground() {
    const networkBg = document.getElementById("networkBg");
    const nodeCount = 20;
    const lineCount = 15;

    // Create nodes
    for (let i = 0; i < nodeCount; i++) {
        const node = document.createElement("div");
        node.className = "network-node";
        node.style.left = Math.random() * 100 + "%";
        node.style.top = Math.random() * 100 + "%";
        node.style.animationDelay = Math.random() * 3 + "s";
        networkBg.appendChild(node);
    }

    // Create lines
    for (let i = 0; i < lineCount; i++) {
        const line = document.createElement("div");
        line.className = "network-line";
        line.style.left = Math.random() * 100 + "%";
        line.style.top = Math.random() * 100 + "%";
        line.style.width = Math.random() * 200 + 100 + "px";
        line.style.transform = `rotate(${Math.random() * 360}deg)`;
        line.style.animationDelay = Math.random() * 4 + "s";
        networkBg.appendChild(line);
    }
}

// Service card interactions
function initServiceCards() {
    const cards = document.querySelectorAll(".service-card");

    cards.forEach((card) => {
        card.addEventListener("mouseenter", function () {
            this.style.zIndex = "10";
        });

        card.addEventListener("mouseleave", function () {
            this.style.zIndex = "1";
        });
    });
}

// Intersection Observer for animations
function initScrollAnimations() {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = "1";
                    entry.target.style.transform = "translateY(0)";
                }
            });
        },
        {
            threshold: 0.1,
            rootMargin: "0px 0px -50px 0px",
        }
    );

    // Initially hide cards for animation
    const cards = document.querySelectorAll(".service-card");
    cards.forEach((card, index) => {
        card.style.opacity = "0";
        card.style.transform = "translateY(50px)";
        card.style.transition = `opacity 0.6s ease ${index * 0.1
            }s, transform 0.6s ease ${index * 0.1}s`;
        observer.observe(card);
    });
}

// Initialize everything when DOM is loaded
document.addEventListener("DOMContentLoaded", function () {
    createNetworkBackground();
    initServiceCards();
    initScrollAnimations();
});

// Add smooth scrolling for any anchor links
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute("href"));
        if (target) {
            target.scrollIntoView({
                behavior: "smooth",
                block: "start",
            });
        }
    });
});

// Conatct us Section

// Network background animation
function createNetworkBackground() {
    const networkBg = document.getElementById("networkBg");
    const nodeCount = 25;
    const lineCount = 18;

    // Create nodes
    for (let i = 0; i < nodeCount; i++) {
        const node = document.createElement("div");
        node.className = "network-node";
        node.style.left = Math.random() * 100 + "%";
        node.style.top = Math.random() * 100 + "%";
        node.style.animationDelay = Math.random() * 3 + "s";
        networkBg.appendChild(node);
    }

    // Create lines
    for (let i = 0; i < lineCount; i++) {
        const line = document.createElement("div");
        line.className = "network-line";
        line.style.left = Math.random() * 100 + "%";
        line.style.top = Math.random() * 100 + "%";
        line.style.width = Math.random() * 200 + 100 + "px";
        line.style.transform = `rotate(${Math.random() * 360}deg)`;
        line.style.animationDelay = Math.random() * 4 + "s";
        networkBg.appendChild(line);
    }
}

// Form handling
function initContactForm() {
    const form = document.getElementById("contactForm");
    const messageContainer = document.getElementById("messageContainer");

    function showMessage(text, type) {
        const message = document.createElement("div");
        message.className = `message ${type}`;
        message.textContent = text;

        messageContainer.innerHTML = "";
        messageContainer.appendChild(message);

        setTimeout(() => {
            message.classList.add("show");
        }, 100);

        setTimeout(() => {
            message.classList.remove("show");
            setTimeout(() => {
                if (messageContainer.contains(message)) {
                    messageContainer.removeChild(message);
                }
            }, 300);
        }, 5000);
    }

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const formData = new FormData(form);
        const submitBtn = form.querySelector(".submit-btn");
        const originalText = submitBtn.innerHTML;

        // Show loading state
        submitBtn.innerHTML = "<span>Sending...</span>";
        submitBtn.style.opacity = "0.7";
        submitBtn.style.cursor = "not-allowed";

        // Simulate form submission (replace with actual endpoint)
        setTimeout(() => {
            // Reset button
            submitBtn.innerHTML = originalText;
            submitBtn.style.opacity = "1";
            submitBtn.style.cursor = "pointer";

            // Show success message
            // showMessage(
            //     "Thank you! Your message has been sent successfully. I'll get back to you within 24 hours.",
            //     "success"
            // );

            // Reset form
            form.reset();
        }, 2000);
    });

    // Real-time validation
    const inputs = form.querySelectorAll("input[required], textarea[required]");
    inputs.forEach((input) => {
        input.addEventListener("blur", function () {
            if (!this.value.trim()) {
                this.style.borderColor = "#ff4444";
            } else {
                this.style.borderColor = "#00ffff";
            }
        });

        input.addEventListener("input", function () {
            if (this.style.borderColor === "rgb(255, 68, 68)") {
                this.style.borderColor = "#333";
            }
        });
    });
}

// Contact item interactions
function initContactItems() {
    const contactItems = document.querySelectorAll(".contact-item[href]");

    contactItems.forEach((item) => {
        item.addEventListener("click", function (e) {
            // Add click animation
            this.style.transform = "translateX(10px) scale(0.98)";
            setTimeout(() => {
                this.style.transform = "translateX(10px)";
            }, 150);
        });
    });
}

// Scroll animations
function initScrollAnimations() {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = "1";
                    entry.target.style.transform = "translateY(0)";
                }
            });
        },
        {
            threshold: 0.1,
            rootMargin: "0px 0px -50px 0px",
        }
    );

    // Initially hide elements for animation
    const animatedElements = document.querySelectorAll(
        ".contact-item, .contact-form-container, .contact-info h3, .contact-info p"
    );
    animatedElements.forEach((element, index) => {
        element.style.opacity = "0";
        element.style.transform = "translateY(30px)";
        element.style.transition = `opacity 0.6s ease ${index * 0.1
            }s, transform 0.6s ease ${index * 0.1}s`;
        observer.observe(element);
    });
}

// Particle cursor effect
function initParticleEffect() {
    let particles = [];
    const maxParticles = 5;

    document.addEventListener("mousemove", function (e) {
        if (particles.length < maxParticles) {
            const particle = document.createElement("div");
            particle.style.cssText = `
        position: fixed;
        width: 4px;
        height: 4px;
        background: #00ffff;
        border-radius: 50%;
        pointer-events: none;
        z-index: 9999;
        opacity: 0.8;
        left: ${e.clientX}px;
        top: ${e.clientY}px;
        animation: particleFade 1s ease-out forwards;
        `;

            document.body.appendChild(particle);
            particles.push(particle);

            setTimeout(() => {
                if (document.body.contains(particle)) {
                    document.body.removeChild(particle);
                }
                particles = particles.filter((p) => p !== particle);
            }, 1000);
        }
    });

    // Add particle animation keyframes
    const style = document.createElement("style");
    style.textContent = `
        @keyframes particleFade {
            0 % { transform: scale(1) translate(0, 0); opacity: 0.8; }
        100% {transform: scale(0) translate(${Math.random() * 100 - 50}px, ${Math.random() * 100 - 50
        }px); opacity: 0; }
                }
        `;
    document.head.appendChild(style);
}

// Typing effect for contact header
function initTypingEffect() {
    const text =
        "Let's collaborate and bring your digital vision to life. I'm always excited to work on innovative projects and help businesses grow through technology.";
    const element = document.querySelector(".contact-header p");
    element.textContent = "";

    let i = 0;

    function typeWriter() {
        if (i < text.length) {
            element.textContent += text.charAt(i);
            i++;
            setTimeout(typeWriter, 30);
        }
    }

    // Start typing effect when element is visible
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                setTimeout(typeWriter, 500);
                observer.unobserve(entry.target);
            }
        });
    });

    observer.observe(element);
}

// Smooth scrolling for anchor links
function initSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener("click", function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute("href"));
            if (target) {
                target.scrollIntoView({
                    behavior: "smooth",
                    block: "start",
                });
            }
        });
    });
}

// Form field animations
function initFormAnimations() {
    const formGroups = document.querySelectorAll(".form-group");

    formGroups.forEach((group) => {
        const input = group.querySelector("input, textarea");
        const label = group.querySelector("label");

        if (input && label) {
            input.addEventListener("focus", function () {
                label.style.color = "#00ffff";
                label.style.transform = "translateY(-2px)";
            });

            input.addEventListener("blur", function () {
                if (!this.value) {
                    label.style.color = "#b0b0b0";
                    label.style.transform = "translateY(0)";
                }
            });
        }
    });
}

// Initialize everything when DOM is loaded
document.addEventListener("DOMContentLoaded", function () {
    createNetworkBackground();
    initContactForm();
    initContactItems();
    initScrollAnimations();
    initParticleEffect();
    initTypingEffect();
    initSmoothScrolling();
    initFormAnimations();
});

// Add some interactive hover effects
document.addEventListener("DOMContentLoaded", function () {
    // Contact item ripple effect
    const contactItems = document.querySelectorAll(".contact-item");
    contactItems.forEach((item) => {
        item.addEventListener("click", function (e) {
            const ripple = document.createElement("span");
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            ripple.style.cssText = `
                        position: absolute;
                        width: ${size}px;
                        height: ${size}px;
                        left: ${x}px;
                        top: ${y}px;
                        background: rgba(0, 255, 255, 0.1);
                        border-radius: 50%;
                        transform: scale(0);
                        pointer-events: none;
                        z-index: 1;
                    `;

            this.appendChild(ripple);

            ripple.animate(
                [
                    {
                        transform: "scale(0)",
                        opacity: 1,
                    },
                    {
                        transform: "scale(1)",
                        opacity: 0,
                    },
                ],
                {
                    duration: 600,
                    easing: "ease-out",
                }
            ).onfinish = () => {
                ripple.remove();
            };
        });
    });

    // Social link pulse effect
    const socialLinks = document.querySelectorAll(".social-link");
    socialLinks.forEach((link) => {
        link.addEventListener("mouseenter", function () {
            this.style.animation = "pulse 0.6s ease-in-out";
        });

        link.addEventListener("mouseleave", function () {
            this.style.animation = "";
        });
    });
});

// Network background animation
function createFooterNetworkBackground() {
    const networkBg = document.getElementById("footerNetworkBg");
    const nodeCount = 20;
    const lineCount = 12;

    // Create nodes
    for (let i = 0; i < nodeCount; i++) {
        const node = document.createElement("div");
        node.className = "network-node";
        node.style.left = Math.random() * 100 + "%";
        node.style.top = Math.random() * 100 + "%";
        node.style.animationDelay = Math.random() * 4 + "s";
        networkBg.appendChild(node);
    }

    // Create lines
    for (let i = 0; i < lineCount; i++) {
        const line = document.createElement("div");
        line.className = "network-line";
        line.style.left = Math.random() * 100 + "%";
        line.style.top = Math.random() * 100 + "%";
        line.style.width = Math.random() * 150 + 80 + "px";
        line.style.transform = `rotate(${Math.random() * 360}deg)`;
        line.style.animationDelay = Math.random() * 5 + "s";
        networkBg.appendChild(line);
    }
}

// Back to top functionality
function initBackToTop() {
    const backToTop = document.getElementById("backToTop");

    // Show/hide button based on scroll position
    window.addEventListener("scroll", function () {
        if (window.pageYOffset > 300) {
            backToTop.classList.add("visible");
        } else {
            backToTop.classList.remove("visible");
        }
    });

    // Scroll to top when clicked
    backToTop.addEventListener("click", function () {
        window.scrollTo({
            top: 0,
            behavior: "smooth",
        });
    });
}

// Initialize everything when DOM is loaded
document.addEventListener("DOMContentLoaded", function () {
    createFooterNetworkBackground();
    initBackToTop();
    initScrollAnimations();
    initSocialLinks();
    initSmoothScrolling();
    initTypingEffect();
});

// Add some additional interactive effects
document.addEventListener("DOMContentLoaded", function () {
    // Footer logo animation
    const footerLogo = document.querySelector(".footer-logo");
    footerLogo.addEventListener("mouseenter", function () {
        const icon = this.querySelector(".footer-logo-icon");
        icon.style.transform = "rotate(360deg) scale(1.1)";
        icon.style.transition = "transform 0.6s ease";
    });

    footerLogo.addEventListener("mouseleave", function () {
        const icon = this.querySelector(".footer-logo-icon");
        icon.style.transform = "rotate(0deg) scale(1)";
    });

    // Add hover effect to footer bottom links
    const bottomLinks = document.querySelectorAll(".footer-links-bottom a");
    bottomLinks.forEach((link) => {
        link.addEventListener("mouseenter", function () {
            this.style.transform = "translateY(-2px)";
            this.style.textShadow = "0 2px 8px rgba(0, 255, 255, 0.3)";
        });

        link.addEventListener("mouseleave", function () {
            this.style.transform = "translateY(0)";
            this.style.textShadow = "none";
        });
    });
});

// Optional: hide menu on resize to avoid positioning glitches
window.addEventListener("resize", () => toggleMenu(false));

init();
animate();


// ==================================================== Contact email js =============================================


document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("contactForm");
    const messageContainer = document.getElementById("messageContainer");
    const submitBtn = form ? form.querySelector(".submit-btn") : null;
    const submitBtnText = submitBtn ? submitBtn.querySelector("span") : null;

    if (!form || !messageContainer) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) return;

    form.addEventListener("submit", async function (e) {
        e.preventDefault();
        messageContainer.innerHTML = "";

        if (submitBtn && submitBtnText) {
            submitBtn.disabled = true;
            submitBtnText.textContent = "Sending...";
        }

        const formData = new FormData(form);
        const data = Object.fromEntries(formData);

        const requiredFields = [
            "firstName",
            "lastName",
            "email",
            "subject",
            "message",
        ];
        const missingFields = requiredFields.filter(
            (field) => !data[field] || data[field].trim() === ""
        );

        if (missingFields.length > 0) {
            messageContainer.innerHTML = `
                    <div class="alert alert-error">
                        Please fill in all required fields: ${missingFields.join(
                ", "
            )}
                    </div>
                `;
            if (submitBtn && submitBtnText) {
                submitBtn.disabled = false;
                submitBtnText.textContent = "Send Message";
            }
            return;
        }

        try {
            const response = await fetch("/contact", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken.getAttribute("content"),
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: JSON.stringify(data),
            });

            const contentType = response.headers.get("content-type");
            if (!contentType || !contentType.includes("application/json")) {
                throw new Error("Server returned non-JSON response");
            }

            const result = await response.json();

            if (result.success) {
                messageContainer.innerHTML = `
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            ${result.message}
                        </div>
                    `;
                form.reset();
            } else {
                if (result.errors) {
                    let errorHtml = '<div class="alert alert-error"><ul>';
                    Object.values(result.errors).forEach((errors) => {
                        errors.forEach((error) => {
                            errorHtml += `<li>${error}</li>`;
                        });
                    });
                    errorHtml += "</ul></div>";
                    messageContainer.innerHTML = errorHtml;
                } else {
                    messageContainer.innerHTML = `
                            <div class="alert alert-error">
                                <i class="fas fa-exclamation-triangle"></i>
                                ${result.message ||
                        "An error occurred. Please try again."
                        }
                            </div>
                        `;
                }
            }
        } catch (error) {
            messageContainer.innerHTML = `
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-triangle"></i>
                        Network error: ${error.message}. Please check your connection and try again.
                    </div>
                `;
        } finally {
            if (submitBtn && submitBtnText) {
                submitBtn.disabled = false;
                submitBtnText.textContent = "Send Message";
            }
        }
    });
});

// Inline alert styles
const styles = `
    .alert {
        padding: 15px;
    margin-bottom: 20px;
    border-radius: 8px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}
    .alert-success {
        background-color: transparent;
    border: 1px solid #ffffff;
    color: #00ffff;
}
    .alert-error {
        background-color: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
}
    .alert ul {
        margin: 0;
    padding-left: 20px;
}
    .alert li {
        margin - bottom: 5px;
}
    .submit-btn:disabled {
        opacity: 0.6;
    cursor: not-allowed;
}
    `;
const styleSheet = document.createElement("style");
styleSheet.textContent = styles;
document.head.appendChild(styleSheet);
