<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kaneishia Aqueni - Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            cursor: none !important;
        }
       

        body {
           
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0a192f 0%, #112240 50%, #0a192f 100%);
    color: #e6f1ff;
    overflow-x: hidden;
    min-height: 100vh;
    cursor: none; /* ✅ biar kursor default hilang */

        }

        .cursor {
        
            position: fixed;
            width: 20px;
            height: 20px;
            border: 2px solid #88ffea;
            border-radius: 50%;
            pointer-events: none;
            transform: translate(-50%, -50%);
            z-index: 9999;
            transition: all 0.1s ease;
            mix-blend-mode: difference;
        }

        .cursor-follower {
      
}
.cursor-follower {
    

            position: fixed;
            width: 40px;
            height: 40px;
            background: rgba(136, 255, 234, 0.1);
            border-radius: 50%;
            pointer-events: none;
            transform: translate(-50%, -50%);
            z-index: 9995;
            transition: all 0.3s ease;
        }

        .cursor.hover {
            width: 30px;
            height: 30px;
            background: #88ffea;
            mix-blend-mode: normal;
        }

        .cursor-follower.hover {
            width: 60px;
            height: 60px;
            background: rgba(136, 255, 234, 0.2);
        }

        .cursor.click {
            transform: translate(-50%, -50%) scale(0.8);
            background: #88ffea;
        }

        .gradient-text {
            background: linear-gradient(45deg, #88ffea, #4dc8e6, #3399cc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-size: 300% 300%;
            animation: gradient 3s ease infinite;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(136, 255, 234, 0.1);
        }

        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            border-color: #88ffea;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .project-card {
            position: relative;
            overflow: hidden;
        }

        .project-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(10, 25, 47, 0.9) 0%, rgba(17, 34, 64, 0.9) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .project-card:hover .project-overlay {
            opacity: 1;
        }

        .type-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(136, 255, 234, 0.2);
            color: #88ffea;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .nav-link {
            position: relative;
            padding: 0.5rem 0;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: #88ffea;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .filter-btn {
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .filter-btn.active {
            background: rgba(136, 255, 234, 0.1);
            border-color: #88ffea;
            color: #88ffea;
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        .scroll-indicator {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #88ffea, #4dc8e6, #3399cc);
            transform-origin: left;
            z-index: 10000;
        }
        
    </style>
</head>
<body>

    <div class="cursor"></div>
<div class="cursor-follower"></div>


    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-[#0a192f]/90 backdrop-blur-md z-50 border-b border-[#88ffea]/10">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="text-2xl font-bold gradient-text">Kaness</div>
                <div class="hidden md:flex space-x-8">
                  
                    <a href="#projects" class="nav-link text-[#e6f1ff] hover:text-[#88ffea] transition-colors">Portofolio</a>
                    <a href="#about" class="nav-link text-[#e6f1ff] hover:text-[#88ffea] transition-colors">Tentang Saya</a>
                    <a href="#contact" class="nav-link text-[#e6f1ff] hover:text-[#88ffea] transition-colors">Kontak</a>
                </div>
                <div class="md:hidden">
                    <button class="text-[#88ffea] p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center justify-center relative overflow-hidden">
        <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-[#88ffea] rounded-full opacity-10 blur-3xl floating"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-[#4dc8e6] rounded-full opacity-10 blur-3xl floating" style="animation-delay: 2s;"></div>
        
        <div class="container mx-auto px-6 text-center z-10">
            <h1 class="text-5xl md:text-7xl font-bold mb-6">
                <span class="gradient-text" style="outline: rgb(0, 0, 0) dotted 3px; outline-offset: 1px;">Kaneishia Aqueni</span>
            </h1>
            <p class="text-xl md:text-2xl text-[#a8b2d1] mb-8 max-w-3xl mx-auto">
           Haloo semuanyaa, inii web portofolio akuu. liatt yukk!!!
        </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                
            </div>
        </div>
        
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
            <svg class="w-8 h-8 text-[#88ffea]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>

      <!-- About Section -->
    <section id="about" class="py-20 bg-[#112240]">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl md:text-5xl font-bold mb-6 gradient-text">Tentang Saya</h2>
                    <p class="text-[#a8b2d1] mb-6 text-lg">
                      Haloo semuanyaa, nama saya Kaneishia Aqueni. sekarang saya kelas 12 jurusan Rekayasa Perangkat Lunak di SMK TELKOM 1 MEDAN, saya lahir di Medan, 18 September 2008.
                    </p>
                    <p class="text-[#a8b2d1] mb-8 text-lg">
                       
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-[#88ffea] font-semibold mb-3">Keahlian</h4>
                            <ul class="text-[#a8b2d1] space-y-2">
                                <li>• UI Design</li>
                                <li>• Figma Prototyping</li>
                                <li>• Canva</li>
                            </ul>
                        </div>
                      
                    </div>
                </div>
                <div class="relative">
                    <div class="relative z-10">
                        <img src="images/22.jpg" alt="Professional portrait of Kaneishia Aqueni in modern workspace environment" class="rounded-2xl w-full shadow-2xl" />
                    </div>
                    <div class="absolute -bottom-6 -right-6 w-64 h-64 bg-[#88ffea] rounded-full opacity-10 blur-3xl"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="py-20 bg-[#0a192f]">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4 gradient-text">Portofolio Saya</h2>
                <p class="text-[#a8b2d1] max-w-2xl mx-auto"></p>
            </div>

          
            <!-- Projects Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Figma Project 1 -->
                <div class="project-card card-hover rounded-2xl bg-[#112240] p-6" data-type="figma">
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img src="images/karya1.png" alt="Modern e-commerce dashboard design with clean UI and data visualization in Figma" class="w-full h-48 object-cover" />
                        <div class="type-badge">Figma</div>
                        <div class="project-overlay">
                           
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Desain UI aplikasi Dimsum</h3>
                </div>
                

             

                <!-- Canva Project 1 -->
                <div class="project-card card-hover rounded-2xl bg-[#112240] p-6" data-type="canva">
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img src="images/karya3.png" alt="Professional business presentation design with infographics and modern layout in Canva" class="w-full h-48 object-cover" />
                        <div class="type-badge">Figma</div>
                        <div class="project-overlay">
                           
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Desain UI Landing Page</h3>
                   
                </div>

               

                <!-- Mobile App 1 -->
                <div class="project-card card-hover rounded-2xl bg-[#112240] p-6" data-type="mobile">
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img src="images/karya5.png" alt="Fitness tracking mobile application with workout plans and progress analytics" class="w-full h-48 object-cover" />
                        <div class="type-badge">Mobile</div>
                        <div class="project-overlay">
                            
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">To Do-List App</h3>
                    
                </div>


  <!-- Figma Project 1 -->
                <div class="project-card card-hover rounded-2xl bg-[#112240] p-6" data-type="figma">
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img src="images/osis.png" alt="Modern e-commerce dashboard design with clean UI and data visualization in Figma" class="w-full h-48 object-cover" />
                        <div class="type-badge">Osis</div>
                        <div class="project-overlay">
                           
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Sekbid Edukasi OSIS</h3>
                </div>
                
<!-- Figma Project 1 -->
                <div class="project-card card-hover rounded-2xl bg-[#112240] p-6" data-type="figma">
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img src="images/prestasi.jpg" alt="Modern e-commerce dashboard design with clean UI and data visualization in Figma" class="w-full h-48 object-cover" />
                        <div class="type-badge">Prestasi</div>
                        <div class="project-overlay">
                           
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Beberapa sertifikat, medali dan piala</h3>
                </div>

  <div class="project-card card-hover rounded-2xl bg-[#112240] p-6" data-type="figma">
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img src="images/karya7.png" alt="Modern e-commerce dashboard design with clean UI and data visualization in Figma" class="w-full h-48 object-cover" />
                        <div class="type-badge">Figma</div>
                        <div class="project-overlay">
                           
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Desain UI Perpustakaan Digital</h3>
                </div>

                  <div class="project-card card-hover rounded-2xl bg-[#112240] p-6" data-type="figma">
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img src="images/sertif1.jpg" alt="Modern e-commerce dashboard design with clean UI and data visualization in Figma" class="w-full h-48 object-cover" />
                        <div class="type-badge">Sertifikat</div>
                        <div class="project-overlay">
                           
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Menjadi Peserta Aktif dalam Olimpiade</h3>
                </div>

                  <div class="project-card card-hover rounded-2xl bg-[#112240] p-6" data-type="figma">
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img src="images/bett2.jpg" alt="Modern e-commerce dashboard design with clean UI and data visualization in Figma" class="w-full h-48 object-cover" />
                        <div class="type-badge">Panitia</div>
                        <div class="project-overlay">
                           
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Panitia Postel 2024 Divisi Kesekre</h3>
                </div>
                
              <div class="project-card card-hover rounded-2xl bg-[#112240] p-6" data-type="figma">
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img src="images/bett1.jpg" alt="Modern e-commerce dashboard design with clean UI and data visualization in Figma" class="w-full h-48 object-cover" />
                        <div class="type-badge">Panitia</div>
                        <div class="project-overlay">
                           
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Panitia PGRI 2024 Divisi Anggota Lomba</h3>
                </div>

                  <div class="project-card card-hover rounded-2xl bg-[#112240] p-6" data-type="figma">
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img src="images/bet5.jpg" alt="Modern e-commerce dashboard design with clean UI and data visualization in Figma" class="w-full h-48 object-cover" />
                        <div class="type-badge">Panitia</div>
                        <div class="project-overlay">
                           
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Panitia Postel 2025 Divisi Koor Lomba</h3>
                </div>

       
              <div class="project-card card-hover rounded-2xl bg-[#112240] p-6" data-type="figma">
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img src="images/bet4.jpg" alt="Modern e-commerce dashboard design with clean UI and data visualization in Figma" class="w-full h-48 object-cover" />
                        <div class="type-badge">Panitia</div>
                        <div class="project-overlay">
                           
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Panitia MPLS 2025 Divisi Kesekre</h3>
                </div>

                       
              <div class="project-card card-hover rounded-2xl bg-[#112240] p-6" data-type="figma">
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img src="images/bet3.jpg" alt="Modern e-commerce dashboard design with clean UI and data visualization in Figma" class="w-full h-48 object-cover" />
                        <div class="type-badge">Sertifikat</div>
                        <div class="project-overlay">
                           
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Panitia Matrikulasi 2025 Divisi Kakak Pembimbing</h3>
                </div>


<div class="project-card card-hover rounded-2xl bg-[#112240] p-6" data-type="figma">
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img src="images/poster1.jpg" alt="Modern e-commerce dashboard design with clean UI and data visualization in Figma" class="w-full h-48 object-cover" />
                        <div class="type-badge">Canva</div>
                        <div class="project-overlay">
                           
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Desain Poster Tema Literasi Project Bahasa Indonesia</h3>
                </div>

                <div class="project-card card-hover rounded-2xl bg-[#112240] p-6" data-type="figma">
                    <div class="relative overflow-hidden rounded-xl mb-4">
                        <img src="images/Sertif3.jpg" alt="Modern e-commerce dashboard design with clean UI and data visualization in Figma" class="w-full h-48 object-cover" />
                        <div class="type-badge">Sertifikat</div>
                        <div class="project-overlay">
                           
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Beasiswa Prestasi Semester Ganjil Tahun 2024</h3>
                </div>

            </div>
        </div>
        
    </section>

  

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-[#0a192f]">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4 gradient-text">Kontak Saya</h2>
               
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                <div class="text-center p-6 bg-[#112240] rounded-2xl card-hover">
                    <div class="w-16 h-16 bg-[#88ffea]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-[#88ffea]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Email</h3>
                    <p class="text-[#a8b2d1]">kaneishia2019@gmail.com</p>
                </div>

                <div class="text-center p-6 bg-[#112240] rounded-2xl card-hover">
                    <div class="w-16 h-16 bg-[#88ffea]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-[#88ffea]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Social Media</h3>
                    <p class="text-[#a8b2d1]">Instagram: @kanessquinii_</p>
                </div>

                <div class="text-center p-6 bg-[#112240] rounded-2xl card-hover">
                    <div class="w-16 h-16 bg-[#88ffea]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-[#88ffea]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-[#e6f1ff] mb-2">Phone</h3>
                    <p class="text-[#a8b2d1]">+62 831 6747 3109</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#020c1b] py-8 border-t border-[#88ffea]/10">
        <div class="container mx-auto px-6 text-center">
            <p class="text-[#a8b2d1]">© 2025 Kaneishia Aqueni. Medan, Indonesia.</p>
        </div>
    </footer>

    <script>    
        // Custom Cursor
        const cursor = document.querySelector('.cursor');
        const cursorFollower = document.querySelector('.cursor-follower');
        const scrollIndicator = document.querySelector('.scroll-indicator');

        document.addEventListener('mousemove', (e) => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';
            
            setTimeout(() => {
                cursorFollower.style.left = e.clientX + 'px';
                cursorFollower.style.top = e.clientY + 'px';
            }, 100);
        });
 </script>
        

</script>