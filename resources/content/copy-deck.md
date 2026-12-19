# Alenkosa Copy Deck

Review draft for the Alenkosa company profile and CMS.

- Source of facts: `D:\ICHSAN\Legal ALK\Compro Alenkosa v6.2.pdf`
- Languages: Indonesian (default), English (US)
- Scope: every public section, listing, detail template, form, SEO field, AI SEO field, and admin label
- Explicitly excluded: owner and CEO details, invented statistics, invented client names, invented addresses or emails

## How to use this deck

1. Review the Indonesian and English side by side.
2. Mark any line that needs a different claim or tone.
3. Approved lines become the seed content and the `lang/` files.
4. After launch, the CMS is the source of truth. This deck remains the reference for voice and structure.

The home sections below follow the current page order: Hero, Clients, About, Direction, Services, Work, Process, Notes, Contact.

## Voice

- Indonesian: calm, precise, ambitious. Active voice, "Anda" for B2B, short paragraphs, concrete nouns.
- English: US English. Same character, shorter sentences. Written natively, not translated word for word.
- Brand voice: a partner who asks sharp questions, then builds. Not a vendor who opens with a slide deck.
- Position Alenkosa as an IT consultant that diagnoses first, then builds. Do not describe it as a software house that only executes a brief.
- Amplify ambition, imagery, and confidence. Never invent numbers, credentials, client names, addresses, timelines, or certifications.
- Keep "Intelligent Systems" and "Intelligent Products" as defined technical categories from the source deck. Do not use "intelligent" as a loose adjective elsewhere.
- Sentence case for headings. No all-caps emphasis inside paragraphs.
- No em dash character. Use periods, commas, colons, or parentheses.
- Do not use the "bukan sekadar X, tapi Y" or "not just X, but Y" formula.

### Banned terms

Indonesian: solusi terbaik, terdepan, revolusioner, tercanggih, one-stop, di era digital, tanpa batas, mengubah segalanya, sinergi, kelas dunia.

English: cutting-edge, seamless, revolutionary, next-generation, AI-powered, game-changer, unlock, empower, leverage, ultimate, world-class, best-in-class, transformative, effortless.

Allowlist: "Tech Development & Intelligence Company", "Intelligent Systems", "Intelligent Products", "AI/ML".

### Length targets

| Field | Target |
|---|---|
| H1 | 40 to 70 characters |
| Meta title | 50 to 60 characters |
| Meta description | 140 to 160 characters |
| Excerpt | 120 to 180 characters |
| AI summary | 200 to 320 characters |
| Image alt text | 60 to 125 characters |

---

## 1. Global

### 1.1 Brand

| Key | Indonesian | English |
|---|---|---|
| Brand name | Alenkosa | Alenkosa |
| Tagline | Tech Development & Intelligence Company | Tech Development & Intelligence Company |
| Short description | Konsultan IT untuk software, sistem IoT, dan solusi AI dari Indonesia. | An IT consultancy for software, IoT systems, and AI solutions from Indonesia. |

### 1.2 Navigation

| Key | Indonesian | English | Destination |
|---|---|---|---|
| Home | Beranda | Home | `/` |
| About | Tentang | About | `#tentang` / `#about` |
| Services | Layanan | Services | `#layanan` / `#services` |
| Work | Portofolio | Work | `#karya` / `#work` |
| Insights | Artikel | Insights | `#catatan` / `#notes` |
| Clients | Klien | Clients | `/klien` / `/en/clients` |
| Contact | Kontak | Contact | `#kontak` / `#contact` |
| Header CTA | Diskusikan Proyek | Start a Project | `#kontak` / `#contact` |
| Menu open | Buka menu | Open menu | aria-label |
| Menu close | Tutup menu | Close menu | aria-label |
| Language switch to Indonesian | Ganti bahasa ke Indonesia | Switch language to Indonesian | aria-label |
| Language switch to English | Ganti bahasa ke Inggris | Switch language to English | aria-label |
| Skip link | Lewati ke konten | Skip to content | aria-label |

### 1.3 Footer

| Key | Indonesian | English |
|---|---|---|
| Tagline | Alenkosa adalah konsultan IT yang membangun software, sistem IoT, dan solusi AI dari Indonesia. | Alenkosa is an IT consultancy that builds software, IoT systems, and AI solutions from Indonesia. |
| Navigation heading | Navigasi | Navigation |
| Contact heading | Kontak | Contact |
| Legal heading | Legal | Legal |
| Privacy link | Kebijakan Privasi | Privacy Policy |
| Copyright | © 2026 Alenkosa. Seluruh hak cipta. | © 2026 Alenkosa. All rights reserved. |
| Back to top | Kembali ke atas | Back to top |

### 1.4 Utility and error states

| Key | Indonesian | English |
|---|---|---|
| Loading | Memuat | Loading |
| Generic error title | Ada yang tidak beres | Something went wrong |
| Generic error body | Kami sedang memperbaiki masalah ini. Muat ulang halaman atau kembali ke beranda. | We are fixing the problem. Reload the page or go back home. |
| 404 title | Halaman tidak ditemukan | Page not found |
| 404 body | Tautan ini mungkin sudah berubah. Kembali ke beranda atau lihat portofolio kami. | This link may have moved. Go back home or see our work. |
| 404 primary CTA | Kembali ke beranda | Back to home |
| 404 secondary CTA | Lihat portofolio | See our work |
| Empty list | Belum ada data. | No records yet. |
| Pagination previous | Sebelumnya | Previous |
| Pagination next | Berikutnya | Next |
| Pagination status | Halaman {current} dari {total} | Page {current} of {total} |

---

## 2. Home

### 2.1 Hero

| Key | Indonesian | English |
|---|---|---|
| Eyebrow | Tech Development & Intelligence Company | Tech Development & Intelligence Company |
| H1 | Teknologi yang berpikir. Sistem yang bekerja. | Technology that thinks. Systems that deliver. |
| Subhead | Kami membantu perusahaan dan instansi publik memahami masalah, celah, dan kebutuhan mereka. Setelah arahnya jelas, kami merancang dan membangun software, sistem IoT, dan solusi AI yang tepat. | We help companies and public institutions understand their problems, gaps, and needs. Once the direction is clear, we design and build the right software, IoT systems, and AI solutions. |
| Primary CTA | Diskusikan Proyek Anda | Start a Conversation |
| Secondary CTA | Lihat Portofolio | See Our Work |
| Capability tags | Software enterprise · IoT & infrastruktur cerdas · AI & analitik real-time · Media digital | Enterprise software · IoT & smart infrastructure · AI & real-time analytics · Digital media |
| System field labels | Software · IoT · AI · Data | Software · IoT · AI · Data |
| System field alt | Diagram sistem Alenkosa yang menghubungkan software, IoT, AI, dan data. | Alenkosa system diagram connecting software, IoT, AI, and data. |
| Logo alt | Logo Alenkosa | Alenkosa logo |

### 2.2 About

| Key | Indonesian | English |
|---|---|---|
| Eyebrow | Tentang Alenkosa | About Alenkosa |
| Heading | Kami mulai dari diagnosis | We start with diagnosis |
| Lead (screen-reader text) | Sebelum menulis kode, kami memetakan masalah, celah, dan kebutuhan Anda. Dari situ kami menentukan apakah yang dibutuhkan adalah software baru, integrasi, perbaikan proses, atau kombinasi ketiganya. | Before writing code, we map your problems, gaps, and needs. From there we decide whether you need new software, an integration, a process fix, or a combination. |

**Lifecycle chart**

| Element | Indonesian | English |
|---|---|---|
| Eyebrow | Lifecycle | Lifecycle |
| Step 01 | Petakan: Masalah, celah, dan kebutuhan | Map: Problems, gaps, and needs |
| Step 02 | Diagnosis: Uji asumsi bersama tim | Diagnose: Test assumptions with your team |
| Step 03 | Tentukan arah: Pilih bentuk solusi | Set direction: Choose the shape of the solution |
| Step 04 | Bangun dan jaga: Sistem berjalan dan dirawat | Build and maintain: The system runs and is cared for |
| Solutions heading | Arah solusi | Solution direction |
| Solution 1 | Software baru | New software |
| Solution 2 | Integrasi | Integration |
| Solution 3 | Perbaikan proses | Process improvement |
| Solution 4 | Kombinasi | Combination |

Layout: the two body paragraphs sit below the lifecycle chart in the left column, followed by the CTA. The right column holds the pillars under a "Disiplin kami" heading.

**Body, Indonesian**

Alenkosa adalah konsultan IT yang juga membangun. Kami bekerja bersama tim Anda untuk memahami operasi, data, dan batasan yang ada. Setelah masalahnya jelas, kami merancang sistem, menulis kode, dan menjaga sistem itu tetap berjalan.

Tim kami mencakup arsitektur software, data dan AI, IoT, keamanan, serta media digital. Satu tim dari diagnosis sampai operasi.

**Body, English**

Alenkosa is an IT consultancy that also builds. We work with your team to understand the operation, the data, and the constraints. Once the problem is clear, we design the system, write the code, and keep it running.

Our team covers software architecture, data and AI, IoT, security, and digital media. One team from diagnosis to operation.

### 2.3 Pillars

Section heading: "Disiplin kami" / "Our disciplines"

#### Pillar 1: Intelligent Product & Software Development

| Key | Indonesian | English |
|---|---|---|
| Lead | Dari masalah operasional ke produk yang dipakai. | From an operational problem to a product people use. |
| Body | Kami memetakan alur kerja dan keputusan yang perlu didukung, lalu membangun produk AI/ML dan software enterprise seperti CRM, ERP, dan sistem geospasial. Arsitekturnya dirancang untuk tumbuh, dengan analitik real-time di dalamnya. | We map the workflows and decisions that need support, then build AI/ML products and enterprise software such as CRM, ERP, and geospatial systems. The architecture is designed to grow, with real-time analytics built in. |

#### Pillar 2: Smart Infrastructure & IoT Solutions

| Key | Indonesian | English |
|---|---|---|
| Lead | Dari data lapangan ke ruang keputusan. | From field data to the decision room. |
| Body | Kami merancang dan mengintegrasikan Smart System, sensor IoT, dan infrastruktur jaringan setelah memahami apa yang perlu dipantau. Datanya mengalir ke dashboard yang membantu tim menjaga keamanan dan efisiensi operasional. | We design and integrate Smart Systems, IoT sensors, and network infrastructure after understanding what needs to be monitored. The data flows into dashboards that help teams protect security and operational efficiency. |

#### Pillar 3: Digital Media Strategy & Communication

| Key | Indonesian | English |
|---|---|---|
| Lead | Dari sistem rumit ke cerita yang dipahami. | From a complex system to a story people understand. |
| Body | Kami memproduksi konten visual dan strategi media digital yang terukur, agar cara kerja sistem Anda mudah dipahami audiens yang tepat. | We produce visual content and measurable digital media strategy so the way your system works is easy for the right audience to understand. |

### 2.4 Services

| Key | Indonesian | English |
|---|---|---|
| Eyebrow | Layanan | Services |
| Heading | Yang kami bangun | What we build |
| Intro | Kami tidak mulai dari daftar teknologi. Kami mulai dari masalah, celah, dan kebutuhan Anda. Setelah arahnya jelas, kami merancang, membangun, dan merawat sistem yang tepat. | We do not start from a technology list. We start from your problems, gaps, and needs. Once the direction is clear, we design, build, and maintain the right system. |
| Section CTA | Bicarakan kebutuhan Anda | Talk through your needs |
| Card CTA | Diskusikan layanan ini | Discuss this service |

#### Service 1: Intelligent Software & Data Development

| Key | Indonesian | English |
|---|---|---|
| Lead | Dari kebutuhan operasional ke software yang dipakai. | From an operational need to software people use. |
| Body | Setelah alur kerja dan keputusan yang perlu didukung jelas, kami membangun platform web, aplikasi mobile, dan dashboard interaktif dengan analitik, machine learning, dan AI di dalamnya. Dari CRM dan ERP hingga sistem geospasial, semuanya dirancang untuk beban kerja nyata. | Once the workflows and decisions that need support are clear, we build web platforms, mobile apps, and interactive dashboards with analytics, machine learning, and AI inside. From CRM and ERP to geospatial systems, each one is designed for real operational load. |
| Bullet 1 | Arsitektur yang siap tumbuh | Architecture built to scale |
| Bullet 2 | Dashboard operasional dan analitik real-time | Operational dashboards and real-time analytics |
| Bullet 3 | Model AI/ML yang terhubung ke alur kerja | AI/ML models wired into daily workflows |
| Best for | Tim yang butuh sistem internal, dashboard, atau produk data. | Teams that need internal systems, dashboards, or data products. |

#### Service 2: Smart Infrastructure & IoT Solutions

| Key | Indonesian | English |
|---|---|---|
| Lead | Dari data lapangan ke keputusan. | From field data to decisions. |
| Body | Kami merencanakan, memasang, dan mengintegrasikan sensor IoT, jaringan, dan Smart Systems setelah memahami apa yang perlu dipantau. Infrastruktur yang kami bangun disiapkan untuk cuaca, beban, dan pertumbuhan di masa depan. | We plan, install, and integrate IoT sensors, networks, and Smart Systems after understanding what needs to be monitored. The infrastructure we build is prepared for weather, load, and future growth. |
| Bullet 1 | Perencanaan dan instalasi sensor | Sensor planning and installation |
| Bullet 2 | Integrasi jaringan dan perangkat | Network and device integration |
| Bullet 3 | Pemantauan dan perawatan berkelanjutan | Ongoing monitoring and maintenance |
| Best for | Gedung, kawasan, dan infrastruktur yang perlu dipantau. | Buildings, sites, and infrastructure that need monitoring. |

#### Service 3: Digital Media Strategy & Visualization

| Key | Indonesian | English |
|---|---|---|
| Lead | Dari sistem rumit ke cerita yang dipahami. | From a complex system to a story people understand. |
| Body | Kami memproduksi video demo produk, company profile, dan visualisasi data yang membuat cara kerja sistem Anda mudah dipahami. Kontennya dirancang untuk penjualan, pelatihan, dan komunikasi brand. | We produce product demo videos, company profiles, and data visualizations that make your system easy to understand. The content is built for sales, training, and brand communication. |
| Bullet 1 | Video demo dan company profile | Product demos and company profiles |
| Bullet 2 | Visualisasi data dan diagram sistem | Data visualization and system diagrams |
| Bullet 3 | Aset presentasi untuk tim penjualan | Presentation assets for sales teams |
| Best for | Peluncuran produk, presentasi penjualan, dan pelatihan. | Product launches, sales presentations, and training. |

#### Service 4: Performance-Driven Social Management

| Key | Indonesian | English |
|---|---|---|
| Lead | Dari konten acak ke komunikasi yang terukur. | From scattered content to measurable communication. |
| Body | Kami mengelola media sosial dengan strategi yang jelas: kreasi konten, campaign digital, dan analisis performa. Setiap keputusan konten mengacu pada data audiens dan tren yang relevan. | We manage social media with a clear strategy: content creation, digital campaigns, and performance analysis. Every content decision follows audience data and relevant trends. |
| Bullet 1 | Strategi konten dan kalender editorial | Content strategy and editorial calendar |
| Bullet 2 | Produksi dan distribusi campaign | Campaign production and distribution |
| Bullet 3 | Laporan performa dan analisis tren | Performance reports and trend analysis |
| Best for | Brand yang perlu konten konsisten dan terukur. | Brands that need consistent, measurable content. |

### 2.5 Vision, mission, values

| Key | Indonesian | English |
|---|---|---|
| Eyebrow | Arah kami | Where we're going |
| Vision label | Visi | Vision |
| Mission label | Misi | Mission |
| Values label | Nilai | Values |

**Vision**

Indonesian: Menjadi mitra teknologi yang dipercaya untuk membaca masalah, merancang solusi, dan membangun sistem yang memberi dampak nyata bagi organisasi di Indonesia.

English: To be a trusted technology partner that reads the problem, designs the solution, and builds systems with real impact for organizations in Indonesia.

**Mission**

Indonesian:
1. Membantu organisasi memahami masalah, celah, dan kebutuhan sebelum memilih teknologi.
2. Merancang dan membangun Intelligent Products, Smart Infrastructure, dan Intelligent Systems yang sesuai konteks operasi.
3. Menjaga sistem tetap relevan melalui kemitraan jangka panjang, keamanan data, dan pengembangan tim.

English:
1. Help organizations understand their problems, gaps, and needs before choosing technology.
2. Design and build Intelligent Products, Smart Infrastructure, and Intelligent Systems that fit the operating context.
3. Keep systems relevant through long-term partnership, data security, and team development.

**Values**

| Value | Indonesian | English |
|---|---|---|
| Innovation | Inovasi: Kami mempertanyakan cara lama sebelum menambah baris kode. | Innovation: We question the old way before we add another line of code. |
| Scalability | Skalabilitas: Yang kami bangun hari ini harus siap menanggung beban tahun depan. | Scalability: What we build today has to carry next year's load. |
| Data-Driven | Berbasis Data: Kami berangkat dari angka, lalu menguji keyakinan kami. | Data-Driven: We start with numbers, then test our assumptions. |

### 2.6 Clients

| Key | Indonesian | English |
|---|---|---|
| Eyebrow | Klien | Clients |
| Heading | Dipercaya oleh | Trusted by |
| Intro | Dari kementerian dan institusi publik hingga perusahaan energi, perbankan, manufaktur, media, dan pendidikan. | From ministries and public institutions to energy, banking, manufacturing, media, and education companies. |
| Logo alt template | Logo {client} | {client} logo |
| Section CTA | Lihat semua klien | See all clients |

### 2.7 Featured work

| Key | Indonesian | English |
|---|---|---|
| Eyebrow | Portofolio | Work |
| Heading | Proyek kami | Our work |
| Intro | Contoh sistem dan antarmuka yang menunjukkan cara kami membangun. | Examples of systems and interfaces that show how we build. |
| Section CTA | Lihat semua portofolio | See all work |
| Empty state | Studi kasus sedang disiapkan. Hubungi kami untuk melihat pekerjaan yang relevan. | Case studies are being prepared. Talk to us about relevant work. |
| Card client label | Klien | Client |
| Card year label | Tahun | Year |
| Card scope label | Lingkup | Scope |
| Card CTA | Lihat proyek | View project |

Placeholder card content lives in `lang/id/placeholders.php` and `lang/en/placeholders.php`. Cards use a `Contoh` or `Sample` badge.

### 2.8 Case study (not used on home; reserved for portfolio detail)

| Key | Indonesian | English |
|---|---|---|
| Eyebrow | Studi kasus | Case study |
| Heading | Dari masalah ke sistem | From problem to system |
| Intro | Dari masalah menjadi solusi dan sistem yang berjalan seutuhnya. | From problem to solution, and a system that runs end to end. |
| Client label | Klien | Client |
| Year label | Tahun | Year |
| Scope label | Lingkup | Scope |
| Read link | Baca studi kasus | Read the case study |
| CTA heading | Punya tantangan serupa? | Working on something similar? |
| CTA button | Mulai diskusi | Start a conversation |
| Empty state | Studi kasus pilihan sedang disiapkan. | A featured case study is being prepared. |

### 2.9 Process and capabilities

| Key | Indonesian | English |
|---|---|---|
| Eyebrow | Proses | Process |
| Heading | Cara kami bekerja | How we work |
| Intro | Empat langkah, dimulai dari diagnosis. Kami tidak menambah teknologi sebelum masalahnya jelas. | Four steps, starting with diagnosis. We do not add technology before the problem is clear. |
| Capabilities heading | Yang kami bawa | What we bring |

**Process steps**

| # | Indonesian | English |
|---|---|---|
| 01 | Diagnosis: Kami mendengar konteks, batasan, dan hasil yang Anda inginkan. Kami juga memetakan apa yang belum berjalan. | Diagnosis: We listen to the context, constraints, and outcome you want. We also map what is not working yet. |
| 02 | Peta masalah: Kami memetakan sistem, data, proses, dan celah yang terlibat. | Map the problem: We map the systems, data, processes, and gaps involved. |
| 03 | Rancang dan bangun: Kami merancang solusi, menulis kode, dan menguji bersama tim Anda. | Design and build: We design the solution, write the code, and test with your team. |
| 04 | Jaga: Kami memantau, merawat, dan mengiterasi setelah sistem berjalan. | Maintain: We monitor, maintain, and iterate after the system goes live. |

**Capabilities**

| # | Indonesian | English |
|---|---|---|
| 01 | Arsitektur software: Struktur yang siap tumbuh dan mudah dirawat. | Software architecture: Structure built to grow and easy to maintain. |
| 02 | Data dan AI: Analitik, machine learning, dan model yang terhubung ke alur kerja. | Data and AI: Analytics, machine learning, and models wired into daily workflows. |
| 03 | IoT dan infrastruktur: Sensor, jaringan, dan sistem lapangan. | IoT and infrastructure: Sensors, networks, and field systems. |
| 04 | Desain dan media: Antarmuka, visualisasi, dan konten yang menjelaskan sistem. | Design and media: Interfaces, visualizations, and content that explain the system. |
| 05 | Keamanan data: Akses, penyimpanan, dan praktik yang menjaga data. | Data security: Access, storage, and practices that protect data. |
| 06 | Perawatan sistem: Pemantauan dan iterasi setelah peluncuran. | System maintenance: Monitoring and iteration after launch. |

### 2.10 Latest insights

| Key | Indonesian | English |
|---|---|---|
| Eyebrow | Artikel | Insights |
| Heading | Catatan dari lapangan | Notes from the field |
| Intro | Catatan tentang memahami masalah, membangun software, dan menjaga sistem tetap berguna. | Notes on understanding problems, building software, and keeping systems useful. |
| Section CTA | Baca semua artikel | Read all insights |
| Empty state | Belum ada artikel. Kami sedang menulis yang pertama. | No articles yet. We are writing the first one. |
| Card category label | Kategori | Category |
| Card read time | {minutes} menit baca | {minutes} min read |
| Card date label | Tanggal | Date |

### 2.11 Contact

| Key | Indonesian | English |
|---|---|---|
| Eyebrow | Kontak | Contact |
| Heading | Mari bicara. | Let's talk. |
| Intro | Ceritakan masalah, celah, atau kebutuhan yang sedang Anda hadapi. Kami akan merespons dengan pertanyaan yang tepat, bukan presentasi panjang. | Tell us about the problem, gap, or need you are facing. We will reply with the right questions, not a long deck. |
| WhatsApp CTA | Chat lewat WhatsApp | Chat on WhatsApp |
| WhatsApp prefilled message | Halo Tim Alenkosa, saya ingin berdiskusi tentang proyek. | Hello Alenkosa team, I'd like to discuss a project. |
| Form divider | Atau kirim pesan | Or send a message |
| Name label | Nama lengkap | Full name |
| Email label | Email | Email |
| WhatsApp label | Nomor WhatsApp (opsional) | WhatsApp number (optional) |
| Message label | Pesan | Message |
| Name placeholder | Nama Anda | Your name |
| Email placeholder | nama@perusahaan.com | name@company.com |
| WhatsApp placeholder | +62 812 0000 0000 | +62 812 0000 0000 |
| Message placeholder | Apa yang sedang Anda hadapi? | What are you dealing with? |
| Consent | Dengan mengirim pesan, Anda setuju kami menyimpan data ini untuk membalas pertanyaan Anda. | By sending this message, you agree that we may store it to reply to your inquiry. |
| Submit | Kirim Pesan | Send Message |
| Submitting | Mengirim | Sending |
| Success | Pesan Anda sudah masuk. Kami akan menghubungi Anda melalui WhatsApp atau email. | Your message is in. We'll reach out by WhatsApp or email. |
| Error | Pesan belum terkirim. Periksa kembali data Anda. | The message did not go through. Check your details and try again. |
| Throttle | Terlalu banyak percobaan. Coba lagi dalam satu menit. | Too many attempts. Try again in a minute. |

---

## 3. Portfolio

### 3.1 Index

| Key | Indonesian | English |
|---|---|---|
| Eyebrow | Portofolio | Work |
| Heading | Proyek kami | Our work |
| Intro | Contoh sistem dan antarmuka yang menunjukkan cara kami membangun. | Examples of systems and interfaces that show how we build. |
| Filter label | Filter | Filter |
| All filter | Semua | All |
| Result count | {count} proyek | {count} projects |
| Card CTA | Lihat proyek | View project |
| Empty state | Portofolio sedang disiapkan. Hubungi kami untuk melihat studi kasus yang relevan. | The portfolio is being prepared. Talk to us about the case studies closest to your problem. |
| Load more | Muat proyek lain | Load more work |

Sector filters: Sektor publik / Public sector, Energi / Energy, Perbankan / Banking, Manufaktur / Manufacturing, Media / Media, Pendidikan / Education.

### 3.2 Detail template

| Key | Indonesian | English |
|---|---|---|
| Breadcrumb | Beranda / Portofolio / {title} | Home / Work / {title} |
| Client label | Klien | Client |
| Year label | Tahun | Year |
| Scope label | Lingkup | Scope |
| Challenge heading | Tantangan | The challenge |
| Approach heading | Pendekatan | Our approach |
| Result heading | Hasil | The result |
| Gallery heading | Galeri | Gallery |
| Visit site | Kunjungi situs | Visit site |
| Share label | Bagikan | Share |
| CTA heading | Punya tantangan serupa? | Working on something similar? |
| CTA body | Ceritakan konteks Anda. Kami akan membantu memetakan langkah berikutnya. | Tell us the context. We'll help map the next step. |
| CTA button | Mulai diskusi | Start a conversation |
| Related heading | Proyek lain | More work |
| Back link | Kembali ke portofolio | Back to work |

Content template for each project:

- Summary: 120 to 180 characters.
- Challenge: 2 to 4 sentences.
- Approach: 2 to 5 sentences.
- Result: 2 to 4 sentences. Use real outcomes only.
- Gallery alt text: describe the screen or site, not "image 1".

---

## 4. Insights

### 4.1 Index

| Key | Indonesian | English |
|---|---|---|
| Eyebrow | Artikel | Insights |
| Heading | Catatan dari lapangan | Notes from the field |
| Intro | Catatan tentang memahami masalah, membangun software, dan menjaga sistem tetap berguna. | Notes on understanding problems, building software, and keeping systems useful. |
| Search placeholder | Cari artikel | Search articles |
| Category label | Kategori | Category |
| All categories | Semua | All |
| Result count | {count} artikel | {count} articles |
| Card CTA | Baca artikel | Read article |
| Read time | {minutes} menit baca | {minutes} min read |
| Empty state | Belum ada artikel. Kami sedang menulis yang pertama. | No articles yet. We are writing the first one. |
| No results | Tidak ada artikel yang cocok. Coba kata kunci lain. | No articles match. Try another search. |

### 4.2 Detail template

| Key | Indonesian | English |
|---|---|---|
| Breadcrumb | Beranda / Artikel / {title} | Home / Insights / {title} |
| Published label | Diterbitkan | Published |
| Updated label | Diperbarui | Updated |
| Read time | {minutes} menit baca | {minutes} min read |
| Author label | Penulis | Author |
| Contents heading | Isi artikel | Contents |
| FAQ heading | Pertanyaan yang sering muncul | Frequently asked questions |
| Sources heading | Sumber | Sources |
| Share label | Bagikan | Share |
| Related heading | Bacaan lain | Related reading |
| Author box heading | Tentang penulis | About the author |
| Back link | Kembali ke artikel | Back to insights |
| Empty FAQ | Belum ada pertanyaan. | No questions yet. |

### 4.3 Author page

| Key | Indonesian | English |
|---|---|---|
| Heading | Tulisan oleh {name} | Writing by {name} |
| Profile label | Profil | Profile |
| Empty state | Belum ada artikel dari penulis ini. | No articles from this author yet. |

### 4.4 Category page

| Key | Indonesian | English |
|---|---|---|
| Heading | Kategori: {name} | Category: {name} |
| Empty state | Belum ada artikel di kategori ini. | No articles in this category yet. |

### 4.5 Editor prompts

Use these prompts inside the CMS to keep articles consistent:

- Summary: what does the reader get from this article in two sentences?
- Key takeaway: what should the reader remember one week later?
- FAQ: which three questions does this article answer?
- Sources: which documents, data, or people support the claims?
- Author bio: what qualifies this person to write about the topic?

---

## 5. Forms and messages

### 5.1 Validation

| Key | Indonesian | English |
|---|---|---|
| Required | Wajib diisi. | This field is required. |
| Invalid email | Masukkan alamat email yang valid. | Enter a valid email address. |
| Too long | Maksimal {max} karakter. | Maximum {max} characters. |
| Invalid phone | Masukkan nomor WhatsApp yang valid. | Enter a valid WhatsApp number. |
| Generic invalid | Periksa kembali isian ini. | Check this field. |
| Honeypot triggered | Pesan tidak dapat diproses. | The message could not be processed. |

### 5.2 Admin login

| Key | Indonesian | English |
|---|---|---|
| Title | Masuk ke panel | Sign in to the panel |
| Email label | Email | Email |
| Password label | Kata sandi | Password |
| Remember | Ingat saya | Remember me |
| Submit | Masuk | Sign in |
| Invalid credentials | Email atau kata sandi tidak cocok. | These credentials do not match our records. |
| Throttle | Terlalu banyak percobaan. Coba lagi dalam satu menit. | Too many attempts. Try again in a minute. |
| Logout | Keluar | Sign out |

---

## 6. Privacy notice

### Indonesian

**Kebijakan Privasi**

Halaman ini menjelaskan data yang kami kumpulkan melalui situs ini dan cara kami memakainya.

**Data yang kami kumpulkan**

Saat Anda mengirim pesan, kami menyimpan nama, email, nomor WhatsApp jika Anda mencantumkannya, dan isi pesan. Kami juga mencatat alamat IP dan informasi browser untuk mencegah penyalahgunaan.

**Mengapa kami menyimpannya**

Kami memakai data ini untuk membalas pertanyaan Anda dan menjaga formulir tetap aman.

**Berapa lama**

Kami menyimpan pesan selama diperlukan untuk menanggapi pertanyaan Anda, lalu menghapusnya sesuai kebutuhan operasional.

**Pihak ketiga**

Kami memakai penyedia hosting dan pengiriman email untuk menjalankan situs ini. Mereka memproses data hanya untuk layanan tersebut.

**Hubungi kami**

Pertanyaan tentang data Anda dapat dikirim melalui WhatsApp di +62 812-5807-0694.

### English

**Privacy Policy**

This page explains what data we collect through this site and how we use it.

**What we collect**

When you send a message, we store your name, email, WhatsApp number if you provide it, and the message itself. We also record your IP address and browser information to prevent abuse.

**Why we store it**

We use this data to reply to your inquiry and keep the form secure.

**How long**

We keep messages for as long as needed to respond to your inquiry, then remove them as part of normal operations.

**Third parties**

We use hosting and email delivery providers to run this site. They process data only for those services.

**Contact us**

Questions about your data can be sent by WhatsApp to +62 812-5807-0694.

---

## 7. SEO copy

### 7.1 Title templates

| Page | Indonesian | English |
|---|---|---|
| Home | Alenkosa \| Konsultan IT, Software, IoT, AI di Indonesia | Alenkosa \| IT Consulting, Software, IoT, and AI in Indonesia |
| Work | Portofolio \| Alenkosa | Work \| Alenkosa |
| Insights | Artikel \| Alenkosa | Insights \| Alenkosa |
| Clients | Klien \| Alenkosa | Clients \| Alenkosa |
| Privacy | Kebijakan Privasi \| Alenkosa | Privacy Policy \| Alenkosa |
| Article | {title} \| Alenkosa | {title} \| Alenkosa |
| Project | {title} \| Alenkosa | {title} \| Alenkosa |
| Category | {name} \| Alenkosa | {name} \| Alenkosa |
| Author | {name} \| Alenkosa | {name} \| Alenkosa |

Section anchors such as `#layanan` and `#kontak` are fragments of the home page. They share the home title, description, and canonical URL. They do not get separate sitemap entries.

### 7.2 Meta descriptions

| Page | Indonesian | English |
|---|---|---|
| Home | Alenkosa adalah konsultan IT yang membantu perusahaan dan instansi publik memahami masalah, celah, dan kebutuhan, lalu membangun sistem yang tepat. | Alenkosa is an IT consultancy that helps companies and public institutions understand their problems, gaps, and needs, then designs and builds systems that fit. |
| Work | Studi kasus Alenkosa di sektor publik, energi, perbankan, dan industri, dari software enterprise hingga infrastruktur IoT. | Alenkosa case studies across public sector, energy, banking, and manufacturing, from enterprise software to IoT infrastructure. |
| Insights | Catatan Alenkosa tentang software, data, IoT, dan sistem yang dipakai setiap hari. | Alenkosa notes on software, data, IoT, and the systems teams use every day. |
| Clients | Logo dan nama klien Alenkosa di sektor publik, energi, perbankan, manufaktur, media, dan pendidikan. | Client logos and names from Alenkosa work across public sector, energy, banking, manufacturing, media, and education. |
| Privacy | Cara Alenkosa mengumpulkan, memakai, dan menyimpan data dari formulir kontak. | How Alenkosa collects, uses, and stores data from the contact form. |

### 7.3 Open Graph

| Key | Indonesian | English |
|---|---|---|
| Home OG title | Alenkosa \| Konsultan IT, Software, IoT, AI di Indonesia | Alenkosa \| IT Consulting, Software, IoT, and AI in Indonesia |
| Home OG description | Konsultan IT untuk software, sistem IoT, dan solusi AI dari Indonesia. | An IT consultancy for software, IoT systems, and AI solutions from Indonesia. |
| Article OG title | {title} | {title} |
| Article OG description | {excerpt} | {excerpt} |
| Project OG title | {title} | {title} |
| Project OG description | {summary} | {summary} |
| OG image alt | Alenkosa, konsultan IT untuk software, IoT, dan AI | Alenkosa, IT consultancy for software, IoT, and AI |

### 7.4 robots.txt comments

Indonesian and English are not needed in the file itself. Use:

```
User-agent: *
Allow: /
Disallow: /admin
Disallow: /preview
Sitemap: https://{domain}/sitemap.xml
```

AI crawler policy is controlled in settings, not in this copy deck.

---

## 8. AI SEO copy

### 8.1 llms.txt

Production file, English with an Indonesian index. Replace `{base_url}` at generation time.

```markdown
# Alenkosa

> Tech Development & Intelligence Company

Alenkosa is an IT consultancy in Indonesia. It helps companies and public institutions understand their problems, gaps, and needs, then designs and builds enterprise software (CRM, ERP, geospatial), IoT systems, AI/ML products, and digital media strategy.

## Company
- [About]({base_url}/en#about): How Alenkosa diagnoses problems and builds the systems that answer them.
- [Services]({base_url}/en#services): Enterprise software, IoT, data visualization, and social media management.
- [Contact]({base_url}/en#contact): WhatsApp and contact form.

## Indonesian
- [Beranda]({base_url}/): Profil perusahaan.
- [Portofolio]({base_url}/portofolio): Studi kasus.
- [Artikel]({base_url}/artikel): Catatan tentang software, data, dan IoT.

## English
- [Home]({base_url}/en): Company profile.
- [Work]({base_url}/en/work): Case studies.
- [Insights]({base_url}/en/articles): Notes on software, data, and IoT.

## Work
{project_list}

## Insights
{article_list}
```

### 8.2 Entity summaries

| Entity | Indonesian | English |
|---|---|---|
| Company | Alenkosa adalah konsultan IT yang juga membangun software enterprise, sistem IoT, produk AI/ML, dan strategi media digital. | Alenkosa is an IT consultancy that also builds enterprise software, IoT systems, AI/ML products, and digital media strategy. |
| Software | Alenkosa membangun software enterprise, platform web dan mobile, dashboard, serta produk AI/ML. | Alenkosa builds enterprise software, web and mobile platforms, dashboards, and AI/ML products. |
| IoT | Alenkosa merencanakan, memasang, dan merawat sensor IoT, Smart Systems, dan infrastruktur jaringan. | Alenkosa plans, installs, and maintains IoT sensors, Smart Systems, and network infrastructure. |
| Media | Alenkosa memproduksi video demo produk, company profile, visualisasi data, dan strategi media digital. | Alenkosa produces product demos, company profiles, data visualizations, and digital media strategy. |
| Social | Alenkosa mengelola strategi media sosial, konten, campaign, dan pelaporan performa. | Alenkosa manages social media strategy, content, campaigns, and performance reporting. |

### 8.3 FAQ bank

#### FAQ 1

Indonesian question: Apa itu Alenkosa?

Indonesian answer: Alenkosa adalah konsultan IT di Indonesia. Kami membantu perusahaan dan institusi publik memahami masalah, celah, dan kebutuhan, lalu merancang dan membangun software enterprise, sistem IoT, produk AI/ML, serta strategi media digital.

English question: What is Alenkosa?

English answer: Alenkosa is an IT consultancy based in Indonesia. We help companies and public institutions understand their problems, gaps, and needs, then design and build enterprise software, IoT systems, AI/ML products, and digital media strategy.

#### FAQ 2

Indonesian question: Apa yang dimaksud dengan Intelligent Systems?

Indonesian answer: Sistem yang menggabungkan software, data, dan model AI untuk membantu tim membaca kondisi dan mengambil keputusan. Kami memakai istilah ini untuk produk dan infrastruktur yang kami bangun.

English question: What does Alenkosa mean by Intelligent Systems?

English answer: Systems that combine software, data, and AI models to help teams read conditions and make decisions. We use the term for the products and infrastructure we build.

#### FAQ 3

Indonesian question: Bisakah Alenkosa masuk ke proyek yang sudah berjalan?

Indonesian answer: Bisa. Kami mulai dengan memetakan sistem dan proses yang ada, lalu menentukan bagian yang perlu diperbaiki, diperluas, atau dibangun ulang.

English question: Can Alenkosa join a project that is already running?

English answer: Yes. We start by mapping the existing system and process, then decide what to fix, extend, or rebuild.

#### FAQ 4

Indonesian question: Apakah Alenkosa menangani perawatan setelah peluncuran?

Indonesian answer: Ya. Untuk software dan infrastruktur, kami menyiapkan pemantauan, perawatan, dan iterasi setelah sistem berjalan.

English question: Does Alenkosa handle maintenance after launch?

English answer: Yes. For software and infrastructure, we set up monitoring, maintenance, and iteration after the system goes live.

#### FAQ 5

Indonesian question: Bagaimana proses kerja sama dimulai?

Indonesian answer: Hubungi kami melalui WhatsApp atau formulir. Kami menjadwalkan diskusi awal untuk memahami masalah, batasan, dan hasil yang Anda inginkan.

English question: How does an engagement start?

English answer: Contact us by WhatsApp or the form. We schedule an initial conversation to understand the problem, constraints, and the outcome you want.

#### FAQ 6

Indonesian question: Sektor apa yang dilayani Alenkosa?

Indonesian answer: Kami bekerja dengan instansi publik, perusahaan energi, perbankan, manufaktur, media, dan pendidikan.

English question: Which sectors does Alenkosa work with?

English answer: We work with public institutions and companies in energy, banking, manufacturing, media, and education.

### 8.4 Article and project AI fields

| Field | Guidance |
|---|---|
| AI summary | Two sentences. Answer the main question in the first sentence. Use plain language. No new facts. |
| Key takeaways | Three to five short lines. Each line stands alone. |
| FAQ | Only questions the content actually answers. No template questions. |
| Sources | Link to named documents or data. No vague "industry reports". |
| Dates | Show published and updated dates. |
| Author | Name and role. Link to the author page. |

---

## 9. Admin copy

The admin ships in Indonesian by default. English strings are included so the panel can follow `APP_LOCALE`.

### 9.1 Navigation and dashboard

| Key | Indonesian | English |
|---|---|---|
| Dashboard | Ringkasan | Overview |
| Articles | Artikel | Articles |
| Work | Portofolio | Work |
| Clients | Klien | Clients |
| Services | Layanan | Services |
| Messages | Pesan | Messages |
| Settings | Pengaturan | Settings |
| Users | Pengguna | Users |
| View site | Lihat situs | View site |
| Logout | Keluar | Sign out |
| Welcome | Selamat datang, {name} | Welcome, {name} |
| Published count | {count} terbit | {count} published |
| Draft count | {count} draf | {count} drafts |
| Unread messages | {count} pesan belum dibaca | {count} unread messages |

### 9.2 Common actions

| Key | Indonesian | English |
|---|---|---|
| Add | Tambah | Add |
| Edit | Edit | Edit |
| Delete | Hapus | Delete |
| Save | Simpan | Save |
| Save draft | Simpan draf | Save draft |
| Publish | Terbitkan | Publish |
| Schedule | Jadwalkan | Schedule |
| Preview | Pratinjau | Preview |
| Cancel | Batal | Cancel |
| Back | Kembali | Back |
| Search | Cari | Search |
| Filter | Filter | Filter |
| Reset | Atur ulang | Reset |
| Apply | Terapkan | Apply |
| Confirm delete | Hapus item ini? Tindakan ini tidak bisa dibatalkan. | Delete this item? This cannot be undone. |
| Saved | Perubahan tersimpan. | Changes saved. |
| Publish conflict | Lengkapi versi Indonesia dan Inggris sebelum menerbitkan. | Complete both the Indonesian and English versions before publishing. |

### 9.3 Statuses

| Key | Indonesian | English |
|---|---|---|
| Draft | Draf | Draft |
| Scheduled | Terjadwal | Scheduled |
| Published | Terbit | Published |
| Inactive | Tidak aktif | Inactive |
| Featured | Unggulan | Featured |

### 9.4 SEO and AI panel

| Key | Indonesian | English |
|---|---|---|
| Panel title | SEO & AI | SEO & AI |
| Meta title | Judul meta | Meta title |
| Meta description | Deskripsi meta | Meta description |
| Canonical URL | URL kanonis | Canonical URL |
| OG image | Gambar OG | OG image |
| Robots | Robots | Robots |
| AI summary | Ringkasan AI | AI summary |
| FAQ | FAQ | FAQ |
| Sources | Sumber | Sources |
| Generate title | Buat judul meta | Generate meta title |
| Generate description | Buat deskripsi | Generate description |
| Generate summary | Buat ringkasan | Generate summary |
| Suggest FAQ | Sarankan FAQ | Suggest FAQs |
| AI disabled | Asisten AI belum aktif. | The AI assistant is not enabled. |

### 9.5 Uploads and fields

| Key | Indonesian | English |
|---|---|---|
| Upload image | Unggah gambar | Upload image |
| Replace image | Ganti gambar | Replace image |
| Remove image | Hapus gambar | Remove image |
| Alt text | Teks alternatif | Alt text |
| Caption | Keterangan | Caption |
| Slug | Slug | Slug |
| Category | Kategori | Category |
| Tags | Tag | Tags |
| Author | Penulis | Author |
| Publish date | Tanggal terbit | Publish date |
| Excerpt | Ringkasan | Excerpt |
| Body | Isi | Body |

---

## 10. Copy QA

Run this before seeding and before every content publish.

- [ ] No em dash character anywhere.
- [ ] No banned term from the list above.
- [ ] Every published record has Indonesian and English copy.
- [ ] No invented number, client name, award, certification, address, email, or timeline.
- [ ] Every claim can be traced to the PDF or to a source the client supplied.
- [ ] Meta titles are 50 to 60 characters.
- [ ] Meta descriptions are 140 to 160 characters.
- [ ] Every image has descriptive alt text.
- [ ] CTAs name the action, not "Learn More" or "Explore".
- [ ] Reading the Indonesian aloud sounds like a person, not a translation.
- [ ] Reading the English aloud sounds native, not literal.
- [ ] No forced three-item lists outside the three pillars, three missions, and three values that come from the source.
- [ ] No "bukan sekadar" or "not just" formula.
- [ ] No fake testimonials, logos, or client quotes.

### Fact boundaries

The deck supports these claims:

- Alenkosa builds enterprise software, including CRM, ERP, and geospatial systems.
- Alenkosa builds AI/ML products and Intelligent Systems.
- Alenkosa plans, installs, and maintains IoT sensors and Smart Systems.
- Alenkosa produces product demos, company profiles, data visualizations, and social media strategy.
- Alenkosa works with public institutions and companies whose logos appear in the deck.
- Contact is WhatsApp +62 812-5807-0694.

The deck does not support these claims, so do not write them:

- A founding year, team size, client count, project count, revenue, or growth percentage.
- An address, email address, office location, or legal registration number.
- A certification, award, partnership tier, or security standard.
- A named client quote or testimonial.
- A delivery timeline or price.