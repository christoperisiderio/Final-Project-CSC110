<script setup lang="ts">
import { Head, useForm } from "@inertiajs/vue3";
import type { Project } from "@/types/project";
defineProps<{ projects: Project[] }>();
const contact = useForm({ name: "", email: "", subject: "", message: "" });
function send() {
    contact.post("/contact", { preserveScroll: true, onSuccess: () => contact.reset() });
}
</script>
<template>
    <Head title="Christoper A. Isiderio"><link rel="stylesheet" href="/style.css" /></Head>
    <div class="portfolio">
        <nav class="navbar" aria-label="Main navigation">
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#Skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#experience">Experience</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>

        <div class="header" id="home">
            <img src="/images/Adobe Suite.png" alt="" class="bg-image" />
            <div class="profile">
                <img src="/images/meme.png" alt="Profile Image" />
                <div class="info">
                    <h1>Christoper A. Isiderio</h1>
                    <p>
                        Hi, I’m Christoper, a creative designer and multimedia artist with a
                        background in Computer Science. I specialize in graphic design, video
                        editing, motion graphics, and digital content creation. I enjoy turning
                        ideas into visually engaging designs and exploring new ways to combine
                        creativity and technology in my work.
                    </p>
                    <br />
                </div>
            </div>
            <div class="tags-and-cta">
                <p class="tagline"><b>TAGLINE:</b> Just do it.</p>
                <div class="cta">
                    <a href="#about" class="button">Learn More</a>
                </div>
            </div>
        </div>
        <div class="about-me" id="about">
            <div class="title">
                <h1>ABOUT ME</h1>
            </div>
            <div class="personal-info">
                <div class="short-bio">
                    <h1>MY BIO</h1>
                    <p>I am a creative person who likes to explore arts and creation.</p>
                    <p>
                        I am a Computer Science Student, a freelance graphic artist and a designer
                        for a student publication.
                    </p>
                </div>
                <div class="hobbies">
                    <h1>MY HOBBIES</h1>
                    <p>
                        <span>Digital Art & Illustration:</span> Creating vector art, digital
                        drawings, and layout designs across tools like Illustrator and Photoshop.
                    </p>
                    <p>
                        <span>Motion Graphics & Animation:</span> Designing kinetic text, visual
                        assets, and VFX animations in After Effects.
                    </p>
                    <p>
                        <span>Video Editing:</span> Cutting and assembling video projects,
                        promotional clips, and motion sequences using Premiere Pro and CapCut.
                    </p>
                    <p>
                        <span>Coding & Software Development:</span> Building web projects,
                        experimenting with Python, and developing applications with Node.js.
                    </p>
                    <p>
                        <span>Video Gaming:</span> Playing PC and mobile games, from narrative
                        action like Resident Evil 4 and Stray to team-based and casual titles like
                        Battlefield 4, Overcooked, and Minecraft.
                    </p>
                    <p>
                        <span>Running & Road Races:</span> Training for and running distance races,
                        including 10k events.
                    </p>
                    <p>
                        <span>Travel & Outdoor Adventures:</span> Exploring regional destinations,
                        adventure parks, and nature spots across Northern Mindanao and Caraga.
                    </p>
                </div>
                <div class="background">
                    <h1>MY BACKGROUND</h1>
                    <p>
                        I’m someone who has always enjoyed creating things and turning ideas into
                        something people can see and connect with. <br />
                        My background in Computer Science introduced me to technology and
                        problem-solving, while my passion for design led me to explore graphic
                        design, <br />
                        video editing, motion graphics, and digital content creation. Over time,
                        I’ve had the opportunity to work on different creative projects, from
                        branding and <br />
                        social media content to event materials, merchandise, and videos. What I
                        enjoy most is being able to take an idea, whether it’s my own or someone
                        else’s, <br />and bring it to life through creativity and design. For me,
                        creativity is more than just making things look good. It’s about telling a
                        story, expressing ideas, <br />
                        and creating something that feels meaningful and memorable.
                    </p>
                </div>
            </div>
        </div>
        <div class="skills" id="Skills">
            <div class="title">
                <h1>MY SKILLS</h1>
            </div>
            <div class="cards">
                <div class="card graphic-artists">
                    <p>Graphic Artists</p>
                </div>
                <div class="card motion-graphics">
                    <p>Motion Graphics</p>
                </div>
                <div class="card video-editing">
                    <p>Video Editing</p>
                </div>
                <div class="card website-developing">
                    <p>Website Developing</p>
                </div>
                <div class="card programming">
                    <p>Programming</p>
                </div>
                <div class="card marketing">
                    <p>Marketing</p>
                </div>
            </div>
        </div>

        <section class="projects" id="projects">
            <div class="title">
                <h1>MY PROJECTS</h1>
            </div>

            <div class="project-grid">
                <p v-if="!projects.length" style="color: white">No published projects yet.</p>
                <article v-for="project in projects" :key="project.id" class="project-card">
                    <img :src="'/images/' + project.cover" alt="" />
                    <div class="project-content">
                        <h2>{{ project.title }}</h2>
                        <p>{{ project.description }}</p>
                        <ul class="tech-list">
                            <li v-for="(tag, i) in project.category.split(',')" :key="i">
                                {{ tag.trim() }}
                            </li>
                        </ul>
                        <a
                            v-if="project.project_url"
                            :href="project.project_url"
                            class="project-link"
                            target="_blank"
                            rel="noopener noreferrer"
                            >View Project</a
                        >
                    </div>
                </article>
            </div>
        </section>

        <section class="experience" id="experience">
            <div class="title">
                <h1>EDUCATION & EXPERIENCE</h1>
            </div>

            <div class="table-wrapper">
                <table class="info-table">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Organization / Role</th>
                            <th>Highlights</th>
                            <th>Period</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Education</td>
                            <td>
                                <strong>Caraga State University</strong>
                                <span>Bachelor of Science in Computer Science</span>
                            </td>
                            <td>
                                <ul>
                                    <li>
                                        Coursework includes Data Structures and Algorithms,
                                        Object-Oriented Programming, Computer Organization, and
                                        Visual Computing.
                                    </li>
                                </ul>
                            </td>
                            <td>Expected May 2027</td>
                        </tr>
                        <tr>
                            <td>Experience</td>
                            <td>
                                <strong
                                    >College of Computing and Information Sciences Local Student
                                    Government</strong
                                >
                                <span>Graphic Artist · Full-Time</span>
                            </td>
                            <td>
                                <ul>
                                    <li>
                                        Designed publication materials and T-shirt layouts in
                                        full-sublimation and minimalist styles.
                                    </li>
                                    <li>
                                        Sold 500+ orders of a single T-shirt design, supporting the
                                        organization's visibility and revenue.
                                    </li>
                                    <li>
                                        Strengthened the organization's visual identity through
                                        consistent graphics and peer design tutorials.
                                    </li>
                                </ul>
                            </td>
                            <td>Aug 2024 – Jan 2026</td>
                        </tr>
                        <tr>
                            <td>Experience</td>
                            <td>
                                <strong>Sub30 Events and Prints</strong>
                                <span>Marathon Graphic Artist · Part-Time</span>
                            </td>
                            <td>
                                <ul>
                                    <li>
                                        Produced 50+ event assets, including posters, medals, logos,
                                        race routes, shirts, and tarpaulins.
                                    </li>
                                    <li>
                                        Led visual production for 5–10 events per year and
                                        coordinated 300+ print-ready materials with event teams and
                                        suppliers.
                                    </li>
                                    <li>
                                        Improved brand consistency by 30%, increased online
                                        engagement by 20–40%, and reduced revisions by 25%.
                                    </li>
                                </ul>
                            </td>
                            <td>Apr 2025 – Feb 2026</td>
                        </tr>
                        <tr>
                            <td>Experience</td>
                            <td>
                                <strong>Freelance · Australia-based Client</strong>
                                <span>Video Editor &amp; Motion Graphics Designer · Full-Time</span>
                            </td>
                            <td>
                                <ul>
                                    <li>
                                        Edited long- and short-form YouTube and social media videos,
                                        including 15–20 minute videos.
                                    </li>
                                    <li>
                                        Improved viewer engagement with dynamic cuts, motion
                                        graphics, subtitles, and sound design.
                                    </li>
                                    <li>
                                        Collaborated remotely across time zones and delivered
                                        revisions on schedule.
                                    </li>
                                </ul>
                            </td>
                            <td>Oct 2025 – Mar 2026</td>
                        </tr>
                        <tr>
                            <td>Experience</td>
                            <td>
                                <strong>Lupon WXC</strong>
                                <span>Esports Graphic Artist · Contract</span>
                            </td>
                            <td>
                                <ul>
                                    <li>
                                        Created publication graphics, livestream overlays, and
                                        digital assets for esports content and campaigns.
                                    </li>
                                    <li>
                                        Managed the Bisdak Nation social media page and produced
                                        daily news, announcements, and community posts.
                                    </li>
                                    <li>
                                        Developed livestream visuals and engagement-focused copy,
                                        delivering assets for broadcasts and scheduled posts.
                                    </li>
                                </ul>
                            </td>
                            <td>Feb 2026 – Sep 2026</td>
                        </tr>
                        <tr>
                            <td>Experience</td>
                            <td>
                                <strong>The Gold Panicles</strong>
                                <span>Graphic Artist for Journalism</span>
                            </td>
                            <td>
                                <ul>
                                    <li>
                                        Designed page layouts, spreads, infographics, and
                                        illustrations for print and digital editions.
                                    </li>
                                    <li>
                                        Worked with editors and writers to turn campus news and
                                        institutional data into clear visual stories under deadline.
                                    </li>
                                    <li>
                                        Created promotional graphics and banners for online channels
                                        to support readership and engagement.
                                    </li>
                                </ul>
                            </td>
                            <td>Sep 2026 – Present</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="contact" id="contact">
            <div class="contact-content">
                <h1>CONTACT</h1>
                <p>Get in touch to discuss a project or collaboration.</p>
                <div class="contact-links">
                    <a href="mailto:christoperisiderio@gmail.com">christoperisiderio@gmail.com</a>
                    <a href="tel:+639245380668">+63 924 538 0668</a>
                    <p>Butuan City, 8600</p>
                </div>
                <form class="contact-form" @submit.prevent="send">
                    <div class="form-field">
                        <label for="contact-name">Name</label>
                        <input
                            id="contact-name"
                            v-model="contact.name"
                            type="text"
                            autocomplete="name"
                            required
                        />
                    </div>
                    <div class="form-field">
                        <label for="contact-email">Email</label>
                        <input
                            id="contact-email"
                            v-model="contact.email"
                            type="email"
                            autocomplete="email"
                            required
                        />
                    </div>
                    <div class="form-field">
                        <label for="contact-subject">Subject</label>
                        <input
                            id="contact-subject"
                            v-model="contact.subject"
                            type="text"
                            required
                        />
                    </div>
                    <div class="form-field">
                        <label for="contact-message">Message</label>
                        <textarea
                            id="contact-message"
                            v-model="contact.message"
                            rows="6"
                            required
                        ></textarea>
                    </div>
                    <p v-for="error in contact.errors" :key="error" role="alert">{{ error }}</p>
                    <p v-if="contact.recentlySuccessful" role="status">Message sent. Thank you!</p>
                    <button :disabled="contact.processing" class="contact-submit" type="submit">
                        Send Message
                    </button>
                </form>
            </div>
        </section>

        <footer class="site-footer">
            <p>&copy; 2026 Christoper A. Isiderio. All rights reserved.</p>
            <a href="/dashboard">Owner sign in</a><a href="#home">Back to top</a>
        </footer>
    </div>
</template>
