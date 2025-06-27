"use client"

import { useState, useEffect, useRef } from "react"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Textarea } from "@/components/ui/textarea"
import { Badge } from "@/components/ui/badge"
import {
  Code,
  Palette,
  Smartphone,
  Database,
  Globe,
  Github,
  Linkedin,
  Mail,
  Phone,
  MapPin,
  ExternalLink,
  Download,
  Moon,
  Sun,
  Menu,
  X,
  ChevronUp,
  Send,
  Play,
  Pause,
  Volume2,
  VolumeX,
  Cpu,
  Layers,
  Zap,
  Rocket,
  Star,
} from "lucide-react"

export default function Portfolio3D() {
  const [isDarkMode, setIsDarkMode] = useState(true)
  const [isMenuOpen, setIsMenuOpen] = useState(false)
  const [activeSection, setActiveSection] = useState("home")
  const [showScrollTop, setShowScrollTop] = useState(false)
  const [mousePosition, setMousePosition] = useState({ x: 0, y: 0 })
  const [isVideoPlaying, setIsVideoPlaying] = useState(true)
  const [isVideoMuted, setIsVideoMuted] = useState(true)
  const videoRef = useRef<HTMLVideoElement>(null)
  const heroRef = useRef<HTMLDivElement>(null)

  const skills = [
    { name: "JavaScript", level: 95, icon: Code, color: "from-yellow-400 to-orange-500" },
    { name: "React/Next.js", level: 92, icon: Globe, color: "from-blue-400 to-cyan-500" },
    { name: "TypeScript", level: 88, icon: Cpu, color: "from-blue-500 to-purple-500" },
    { name: "Node.js", level: 85, icon: Database, color: "from-green-400 to-emerald-500" },
    { name: "Python", level: 82, icon: Zap, color: "from-purple-400 to-pink-500" },
    { name: "UI/UX Design", level: 78, icon: Palette, color: "from-pink-400 to-red-500" },
    { name: "Mobile Dev", level: 75, icon: Smartphone, color: "from-cyan-400 to-blue-500" },
    { name: "Cloud/DevOps", level: 80, icon: Layers, color: "from-indigo-400 to-purple-500" },
  ]

  const projects = [
    {
      id: 1,
      title: "AI-Powered E-Commerce Platform",
      description:
        "Next-generation e-commerce solution with AI recommendations, real-time analytics, and seamless payment integration.",
      image: "/placeholder.svg?height=400&width=600",
      tech: ["React", "Node.js", "TensorFlow", "AWS", "Stripe"],
      liveUrl: "#",
      githubUrl: "#",
      featured: true,
    },
    {
      id: 2,
      title: "3D Data Visualization Dashboard",
      description:
        "Interactive 3D dashboard for complex data visualization with WebGL rendering and real-time updates.",
      image: "/placeholder.svg?height=400&width=600",
      tech: ["Three.js", "D3.js", "WebGL", "Python", "FastAPI"],
      liveUrl: "#",
      githubUrl: "#",
      featured: true,
    },
    {
      id: 3,
      title: "Blockchain DeFi Application",
      description: "Decentralized finance platform with smart contracts, yield farming, and liquidity pools.",
      image: "/placeholder.svg?height=400&width=600",
      tech: ["Solidity", "Web3.js", "React", "Ethereum", "IPFS"],
      liveUrl: "#",
      githubUrl: "#",
      featured: true,
    },
    {
      id: 4,
      title: "AR Mobile Game",
      description: "Augmented reality mobile game with real-world object recognition and multiplayer features.",
      image: "/placeholder.svg?height=400&width=600",
      tech: ["Unity", "ARCore", "C#", "Firebase"],
      liveUrl: "#",
      githubUrl: "#",
      featured: false,
    },
    {
      id: 5,
      title: "IoT Smart Home System",
      description: "Complete IoT ecosystem for smart home automation with voice control and mobile app.",
      image: "/placeholder.svg?height=400&width=600",
      tech: ["React Native", "Python", "MQTT", "Raspberry Pi"],
      liveUrl: "#",
      githubUrl: "#",
      featured: false,
    },
    {
      id: 6,
      title: "Neural Network Visualizer",
      description: "Interactive tool for visualizing and understanding neural network architectures and training.",
      image: "/placeholder.svg?height=400&width=600",
      tech: ["Python", "TensorFlow", "D3.js", "Flask"],
      liveUrl: "#",
      githubUrl: "#",
      featured: false,
    },
  ]

  useEffect(() => {
    const handleScroll = () => {
      const sections = ["home", "about", "skills", "portfolio", "contact"]
      const scrollPosition = window.scrollY + 100

      // Show/hide scroll to top button
      setShowScrollTop(window.scrollY > 500)

      // Update active section
      for (const section of sections) {
        const element = document.getElementById(section)
        if (element) {
          const offsetTop = element.offsetTop
          const offsetHeight = element.offsetHeight

          if (scrollPosition >= offsetTop && scrollPosition < offsetTop + offsetHeight) {
            setActiveSection(section)
            break
          }
        }
      }
    }

    const handleMouseMove = (e: MouseEvent) => {
      setMousePosition({ x: e.clientX, y: e.clientY })
    }

    window.addEventListener("scroll", handleScroll)
    window.addEventListener("mousemove", handleMouseMove)

    return () => {
      window.removeEventListener("scroll", handleScroll)
      window.removeEventListener("mousemove", handleMouseMove)
    }
  }, [])

  const scrollToSection = (sectionId: string) => {
    const element = document.getElementById(sectionId)
    if (element) {
      element.scrollIntoView({ behavior: "smooth" })
    }
    setIsMenuOpen(false)
  }

  const scrollToTop = () => {
    window.scrollTo({ top: 0, behavior: "smooth" })
  }

  const toggleVideo = () => {
    if (videoRef.current) {
      if (isVideoPlaying) {
        videoRef.current.pause()
      } else {
        videoRef.current.play()
      }
      setIsVideoPlaying(!isVideoPlaying)
    }
  }

  const toggleVideoSound = () => {
    if (videoRef.current) {
      videoRef.current.muted = !isVideoMuted
      setIsVideoMuted(!isVideoMuted)
    }
  }

  return (
    <div
      className={`min-h-screen transition-all duration-500 ${
        isDarkMode
          ? "bg-gradient-to-br from-slate-900 via-blue-900 to-slate-900"
          : "bg-gradient-to-br from-gray-50 via-blue-50 to-gray-50"
      }`}
    >
      {/* Fixed Header */}
      <header className="fixed top-0 left-0 right-0 z-50 backdrop-blur-md bg-slate-900/20 border-b border-cyan-500/20">
        <div className="container mx-auto px-4 py-4">
          <div className="flex items-center justify-between">
            <div className="text-2xl font-bold bg-gradient-to-r from-cyan-400 via-blue-400 to-purple-400 bg-clip-text text-transparent">
              {"<DevMaster3D />"}
            </div>

            {/* Desktop Navigation */}
            <nav className="hidden md:flex items-center space-x-8">
              {["home", "about", "skills", "portfolio", "contact"].map((section) => (
                <button
                  key={section}
                  onClick={() => scrollToSection(section)}
                  className={`capitalize transition-all duration-300 hover:text-cyan-400 hover:scale-110 ${
                    activeSection === section
                      ? "text-cyan-400 drop-shadow-[0_0_10px_rgba(34,211,238,0.5)]"
                      : "text-white/80"
                  }`}
                >
                  {section}
                </button>
              ))}
            </nav>

            <div className="flex items-center space-x-4">
              <Button
                variant="ghost"
                size="icon"
                onClick={() => setIsDarkMode(!isDarkMode)}
                className="hover:bg-cyan-500/20 hover:scale-110 transition-all duration-300"
              >
                {isDarkMode ? <Sun className="w-5 h-5 text-yellow-400" /> : <Moon className="w-5 h-5 text-blue-600" />}
              </Button>

              <Button
                variant="ghost"
                size="icon"
                onClick={() => setIsMenuOpen(!isMenuOpen)}
                className="md:hidden hover:bg-cyan-500/20 hover:scale-110 transition-all duration-300"
              >
                {isMenuOpen ? <X className="w-6 h-6" /> : <Menu className="w-6 h-6" />}
              </Button>
            </div>
          </div>

          {/* Mobile Navigation */}
          {isMenuOpen && (
            <nav className="md:hidden mt-4 pb-4 border-t border-cyan-500/20">
              <div className="flex flex-col space-y-3 pt-4">
                {["home", "about", "skills", "portfolio", "contact"].map((section) => (
                  <button
                    key={section}
                    onClick={() => scrollToSection(section)}
                    className={`capitalize text-left transition-all duration-300 hover:text-cyan-400 hover:translate-x-2 ${
                      activeSection === section ? "text-cyan-400" : "text-white/80"
                    }`}
                  >
                    {section}
                  </button>
                ))}
              </div>
            </nav>
          )}
        </div>
      </header>

      {/* Hero Section with Background Video */}
      <section
        id="home"
        className="relative min-h-screen flex items-center justify-center overflow-hidden"
        ref={heroRef}
      >
        {/* Background Video */}
        <video
          ref={videoRef}
          autoPlay
          loop
          muted={isVideoMuted}
          playsInline
          className="absolute inset-0 w-full h-full object-cover z-0"
        >
          <source src="/placeholder-video.mp4" type="video/mp4" />
          {/* Fallback gradient background */}
          <div className="absolute inset-0 bg-gradient-to-br from-blue-900 via-purple-900 to-slate-900"></div>
        </video>

        {/* Video Overlay */}
        <div className="absolute inset-0 bg-gradient-to-br from-slate-900/70 via-blue-900/50 to-purple-900/70 z-10"></div>

        {/* Animated Particles */}
        <div className="absolute inset-0 z-20">
          {[...Array(50)].map((_, i) => (
            <div
              key={i}
              className="absolute w-1 h-1 bg-cyan-400 rounded-full animate-pulse"
              style={{
                left: `${Math.random() * 100}%`,
                top: `${Math.random() * 100}%`,
                animationDelay: `${Math.random() * 3}s`,
                animationDuration: `${2 + Math.random() * 3}s`,
              }}
            ></div>
          ))}
        </div>

        {/* Video Controls */}
        <div className="absolute top-24 right-4 z-30 flex space-x-2">
          <Button
            variant="ghost"
            size="icon"
            onClick={toggleVideo}
            className="bg-black/20 backdrop-blur-sm hover:bg-black/40 transition-all duration-300"
          >
            {isVideoPlaying ? <Pause className="w-4 h-4" /> : <Play className="w-4 h-4" />}
          </Button>
          <Button
            variant="ghost"
            size="icon"
            onClick={toggleVideoSound}
            className="bg-black/20 backdrop-blur-sm hover:bg-black/40 transition-all duration-300"
          >
            {isVideoMuted ? <VolumeX className="w-4 h-4" /> : <Volume2 className="w-4 h-4" />}
          </Button>
        </div>

        {/* Hero Content */}
        <div className="relative z-30 container mx-auto px-4 text-center">
          <div className="space-y-8 animate-fade-in-up">
            {/* 3D Profile Image */}
            <div className="relative mx-auto w-40 h-40 mb-8">
              <div
                className="absolute inset-0 bg-gradient-to-r from-cyan-400 to-purple-500 rounded-full animate-spin-slow"
                style={{ animationDuration: "10s" }}
              ></div>
              <div className="absolute inset-2 bg-slate-900 rounded-full"></div>
              <img
                src="/placeholder.svg?height=144&width=144"
                alt="Profile"
                className="absolute inset-4 w-32 h-32 rounded-full object-cover border-2 border-cyan-400/50 hover:scale-110 transition-transform duration-500"
                style={{
                  transform: `perspective(1000px) rotateX(${mousePosition.y * 0.01}deg) rotateY(${
                    mousePosition.x * 0.01
                  }deg)`,
                }}
              />
            </div>

            <h1 className="text-5xl md:text-7xl font-bold mb-6">
              <span className="bg-gradient-to-r from-cyan-400 via-blue-400 to-purple-400 bg-clip-text text-transparent drop-shadow-2xl">
                Alex Chen
              </span>
            </h1>

            <div className="text-2xl md:text-3xl mb-6 text-white/90">
              <span className="inline-block animate-bounce">🚀</span>
              <span className="ml-2">3D Web Developer & Digital Artist</span>
            </div>

            <p className="text-lg max-w-3xl mx-auto mb-8 text-white/80 leading-relaxed">
              Crafting immersive digital experiences with cutting-edge 3D technologies, WebGL, and modern web
              frameworks. Transforming ideas into interactive realities that push the boundaries of web development.
            </p>

            <div className="flex flex-col sm:flex-row gap-6 justify-center items-center">
              <Button
                onClick={() => scrollToSection("portfolio")}
                className="group bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-600 hover:to-blue-600 text-white px-8 py-4 rounded-full text-lg font-semibold transform hover:scale-110 transition-all duration-300 shadow-[0_0_30px_rgba(34,211,238,0.3)] hover:shadow-[0_0_50px_rgba(34,211,238,0.5)]"
              >
                <Rocket className="w-5 h-5 mr-2 group-hover:animate-bounce" />
                Explore My Universe
              </Button>
              <Button
                variant="outline"
                className="border-2 border-cyan-400 text-cyan-400 hover:bg-cyan-400 hover:text-slate-900 px-8 py-4 rounded-full text-lg font-semibold transform hover:scale-110 transition-all duration-300 bg-transparent backdrop-blur-sm"
              >
                <Download className="w-5 h-5 mr-2" />
                Download CV
              </Button>
            </div>

            <div className="flex justify-center space-x-8 mt-12">
              {[
                { icon: Github, href: "#", color: "hover:text-purple-400" },
                { icon: Linkedin, href: "#", color: "hover:text-blue-400" },
                { icon: Mail, href: "#", color: "hover:text-cyan-400" },
              ].map(({ icon: Icon, href, color }, index) => (
                <a
                  key={index}
                  href={href}
                  className={`text-white/60 ${color} transform hover:scale-125 transition-all duration-300 hover:drop-shadow-[0_0_10px_currentColor]`}
                >
                  <Icon className="w-8 h-8" />
                </a>
              ))}
            </div>
          </div>
        </div>

        {/* Floating 3D Elements */}
        <div className="absolute inset-0 z-20 pointer-events-none">
          <div
            className="absolute top-1/4 left-1/4 w-20 h-20 bg-gradient-to-r from-cyan-400/20 to-blue-500/20 rounded-lg backdrop-blur-sm animate-float"
            style={{
              transform: `perspective(1000px) rotateX(45deg) rotateY(45deg) translateZ(${
                Math.sin(Date.now() * 0.001) * 20
              }px)`,
              animationDelay: "0s",
            }}
          ></div>
          <div
            className="absolute top-3/4 right-1/4 w-16 h-16 bg-gradient-to-r from-purple-400/20 to-pink-500/20 rounded-full backdrop-blur-sm animate-float"
            style={{
              transform: `perspective(1000px) rotateX(-45deg) rotateY(-45deg) translateZ(${
                Math.cos(Date.now() * 0.001) * 15
              }px)`,
              animationDelay: "1s",
            }}
          ></div>
        </div>
      </section>

      {/* About Section */}
      <section id="about" className="py-20 relative">
        <div className="container mx-auto px-4">
          <div className="text-center mb-16">
            <h2 className="text-4xl md:text-5xl font-bold mb-6 bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent">
              About Me
            </h2>
            <div className="w-24 h-1 bg-gradient-to-r from-cyan-400 to-purple-400 mx-auto mb-8"></div>
          </div>

          <div className="grid lg:grid-cols-2 gap-16 items-center">
            <div className="space-y-8">
              <div className="glassmorphism-card p-8 rounded-2xl">
                <h3 className="text-2xl font-bold mb-6 text-white">Digital Architect & Code Artist</h3>
                <p className="text-white/80 leading-relaxed mb-6">
                  I'm a passionate 3D web developer and digital artist with 6+ years of experience creating immersive
                  digital experiences. My expertise spans from WebGL and Three.js to modern frameworks like React and
                  Next.js, always pushing the boundaries of what's possible on the web.
                </p>
                <p className="text-white/80 leading-relaxed mb-6">
                  When I'm not crafting pixel-perfect interfaces or optimizing 3D rendering pipelines, you'll find me
                  exploring emerging technologies like WebXR, AI-powered design tools, or contributing to open-source
                  projects that shape the future of web development.
                </p>

                <div className="grid grid-cols-2 gap-6">
                  {[
                    { label: "Projects", value: "75+", icon: Rocket },
                    { label: "Experience", value: "6+ Years", icon: Star },
                    { label: "Clients", value: "50+", icon: Globe },
                    { label: "Awards", value: "12", icon: Zap },
                  ].map(({ label, value, icon: Icon }, index) => (
                    <div key={index} className="text-center group">
                      <div className="w-16 h-16 bg-gradient-to-r from-cyan-500 to-purple-500 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform duration-300">
                        <Icon className="w-8 h-8 text-white" />
                      </div>
                      <div className="text-2xl font-bold text-cyan-400 mb-1">{value}</div>
                      <div className="text-white/60 text-sm">{label}</div>
                    </div>
                  ))}
                </div>
              </div>
            </div>

            <div className="relative">
              <div className="glassmorphism-card p-8 rounded-2xl">
                <img
                  src="/placeholder.svg?height=500&width=400"
                  alt="About me"
                  className="w-full rounded-lg shadow-2xl hover:scale-105 transition-transform duration-500"
                />
              </div>
              {/* Floating elements */}
              <div className="absolute -top-6 -right-6 w-24 h-24 bg-gradient-to-r from-cyan-400/30 to-purple-500/30 rounded-full backdrop-blur-sm animate-pulse"></div>
              <div className="absolute -bottom-6 -left-6 w-32 h-32 bg-gradient-to-r from-blue-400/20 to-cyan-500/20 rounded-lg backdrop-blur-sm animate-float"></div>
            </div>
          </div>
        </div>
      </section>

      {/* Skills Section */}
      <section id="skills" className="py-20 relative">
        <div className="container mx-auto px-4">
          <div className="text-center mb-16">
            <h2 className="text-4xl md:text-5xl font-bold mb-6 bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent">
              Skills & Technologies
            </h2>
            <div className="w-24 h-1 bg-gradient-to-r from-cyan-400 to-purple-400 mx-auto mb-8"></div>
          </div>

          <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            {skills.map((skill, index) => (
              <div
                key={index}
                className="group glassmorphism-card p-6 rounded-2xl hover:scale-105 transition-all duration-500"
                style={{
                  transform: `perspective(1000px) rotateX(${mousePosition.y * 0.005}deg) rotateY(${
                    mousePosition.x * 0.005
                  }deg)`,
                }}
              >
                <div className="text-center">
                  <div
                    className={`w-16 h-16 bg-gradient-to-r ${skill.color} rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 group-hover:rotate-12 transition-all duration-300`}
                  >
                    <skill.icon className="w-8 h-8 text-white" />
                  </div>
                  <h3 className="text-lg font-semibold mb-4 text-white">{skill.name}</h3>

                  {/* 3D Progress Bar */}
                  <div className="relative">
                    <div className="w-full h-3 bg-white/10 rounded-full overflow-hidden backdrop-blur-sm">
                      <div
                        className={`h-full bg-gradient-to-r ${skill.color} rounded-full transition-all duration-1000 ease-out relative`}
                        style={{ width: `${skill.level}%` }}
                      >
                        <div className="absolute inset-0 bg-white/20 animate-pulse"></div>
                      </div>
                    </div>
                    <span className="text-sm text-cyan-400 font-semibold mt-2 block">{skill.level}%</span>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Portfolio Section */}
      <section id="portfolio" className="py-20 relative">
        <div className="container mx-auto px-4">
          <div className="text-center mb-16">
            <h2 className="text-4xl md:text-5xl font-bold mb-6 bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent">
              Featured Projects
            </h2>
            <div className="w-24 h-1 bg-gradient-to-r from-cyan-400 to-purple-400 mx-auto mb-8"></div>
            <p className="text-white/80 max-w-3xl mx-auto text-lg">
              Explore my latest creations where cutting-edge technology meets innovative design. Each project represents
              a unique challenge solved with creativity and technical excellence.
            </p>
          </div>

          {/* Featured Projects */}
          <div className="grid lg:grid-cols-2 xl:grid-cols-3 gap-8 mb-16">
            {projects
              .filter((project) => project.featured)
              .map((project, index) => (
                <div
                  key={project.id}
                  className="group glassmorphism-card rounded-2xl overflow-hidden hover:scale-105 transition-all duration-500"
                  style={{
                    transform: `perspective(1000px) rotateX(${mousePosition.y * 0.002}deg) rotateY(${
                      mousePosition.x * 0.002
                    }deg)`,
                  }}
                >
                  <div className="relative overflow-hidden">
                    <img
                      src={project.image || "/placeholder.svg"}
                      alt={project.title}
                      className="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700"
                    />
                    <div className="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div className="absolute bottom-4 right-4 flex space-x-2 opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-y-4 group-hover:translate-y-0">
                      <Button
                        size="sm"
                        className="bg-cyan-500 hover:bg-cyan-600 shadow-[0_0_20px_rgba(34,211,238,0.5)]"
                      >
                        <ExternalLink className="w-4 h-4" />
                      </Button>
                      <Button
                        size="sm"
                        variant="outline"
                        className="border-white text-white hover:bg-white hover:text-black bg-transparent backdrop-blur-sm"
                      >
                        <Github className="w-4 h-4" />
                      </Button>
                    </div>
                  </div>
                  <div className="p-6">
                    <h3 className="text-xl font-bold mb-3 text-white group-hover:text-cyan-400 transition-colors duration-300">
                      {project.title}
                    </h3>
                    <p className="text-white/70 mb-4 leading-relaxed">{project.description}</p>
                    <div className="flex flex-wrap gap-2">
                      {project.tech.map((tech, techIndex) => (
                        <Badge
                          key={techIndex}
                          className="bg-gradient-to-r from-cyan-500/20 to-purple-500/20 text-cyan-400 border-cyan-500/30 backdrop-blur-sm hover:scale-110 transition-transform duration-200"
                        >
                          {tech}
                        </Badge>
                      ))}
                    </div>
                  </div>
                </div>
              ))}
          </div>

          {/* Other Projects */}
          <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            {projects
              .filter((project) => !project.featured)
              .map((project, index) => (
                <div
                  key={project.id}
                  className="group glassmorphism-card rounded-xl overflow-hidden hover:scale-105 transition-all duration-500"
                >
                  <div className="relative overflow-hidden">
                    <img
                      src={project.image || "/placeholder.svg"}
                      alt={project.title}
                      className="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500"
                    />
                    <div className="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div className="absolute bottom-2 right-2 flex space-x-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                      <Button size="sm" className="bg-cyan-500 hover:bg-cyan-600 p-2">
                        <ExternalLink className="w-3 h-3" />
                      </Button>
                      <Button
                        size="sm"
                        variant="outline"
                        className="border-white text-white hover:bg-white hover:text-black p-2 bg-transparent"
                      >
                        <Github className="w-3 h-3" />
                      </Button>
                    </div>
                  </div>
                  <div className="p-4">
                    <h3 className="text-lg font-semibold mb-2 text-white">{project.title}</h3>
                    <p className="text-white/60 text-sm mb-3 line-clamp-2">{project.description}</p>
                    <div className="flex flex-wrap gap-1">
                      {project.tech.slice(0, 3).map((tech, techIndex) => (
                        <Badge key={techIndex} className="bg-cyan-500/20 text-cyan-400 text-xs border-cyan-500/30">
                          {tech}
                        </Badge>
                      ))}
                      {project.tech.length > 3 && (
                        <Badge className="bg-gray-500/20 text-gray-400 text-xs">+{project.tech.length - 3}</Badge>
                      )}
                    </div>
                  </div>
                </div>
              ))}
          </div>
        </div>
      </section>

      {/* Contact Section */}
      <section id="contact" className="py-20 relative">
        <div className="container mx-auto px-4">
          <div className="text-center mb-16">
            <h2 className="text-4xl md:text-5xl font-bold mb-6 bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent">
              Let's Create Something Amazing
            </h2>
            <div className="w-24 h-1 bg-gradient-to-r from-cyan-400 to-purple-400 mx-auto mb-8"></div>
            <p className="text-white/80 max-w-3xl mx-auto text-lg">
              Ready to bring your vision to life? Let's collaborate and create extraordinary digital experiences
              together.
            </p>
          </div>

          <div className="grid lg:grid-cols-2 gap-12">
            {/* Contact Information */}
            <div className="space-y-8">
              <div className="glassmorphism-card p-8 rounded-2xl">
                <h3 className="text-2xl font-bold mb-6 text-white">Get In Touch</h3>
                <p className="text-white/70 mb-8 leading-relaxed">
                  I'm always excited to discuss new projects, creative ideas, or opportunities to be part of your
                  visions. Let's start a conversation!
                </p>

                <div className="space-y-6">
                  {[
                    { icon: Mail, label: "Email", value: "alex.chen@email.com", color: "from-cyan-500 to-blue-500" },
                    { icon: Phone, label: "Phone", value: "+1 (555) 123-4567", color: "from-purple-500 to-pink-500" },
                    {
                      icon: MapPin,
                      label: "Location",
                      value: "San Francisco, CA",
                      color: "from-green-500 to-emerald-500",
                    },
                  ].map(({ icon: Icon, label, value, color }, index) => (
                    <div key={index} className="flex items-center space-x-4 group">
                      <div
                        className={`w-12 h-12 bg-gradient-to-r ${color} rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300`}
                      >
                        <Icon className="w-6 h-6 text-white" />
                      </div>
                      <div>
                        <h4 className="font-semibold text-white">{label}</h4>
                        <p className="text-white/70">{value}</p>
                      </div>
                    </div>
                  ))}
                </div>
              </div>

              {/* Interactive Map Placeholder */}
              <div className="glassmorphism-card rounded-2xl h-64 flex items-center justify-center">
                <div className="text-center text-white/60">
                  <MapPin className="w-12 h-12 mx-auto mb-4 text-cyan-400" />
                  <p className="text-lg">Interactive 3D Map</p>
                  <p className="text-sm">Google Maps integration would go here</p>
                </div>
              </div>
            </div>

            {/* Contact Form */}
            <div className="glassmorphism-card p-8 rounded-2xl">
              <form className="space-y-6">
                <div className="grid md:grid-cols-2 gap-4">
                  <div>
                    <Label htmlFor="name" className="text-white mb-2 block">
                      Name
                    </Label>
                    <Input
                      id="name"
                      className="bg-white/10 border-white/20 text-white placeholder:text-white/50 focus:border-cyan-400 focus:ring-cyan-400/20 backdrop-blur-sm"
                      placeholder="Your name"
                    />
                  </div>
                  <div>
                    <Label htmlFor="email" className="text-white mb-2 block">
                      Email
                    </Label>
                    <Input
                      id="email"
                      type="email"
                      className="bg-white/10 border-white/20 text-white placeholder:text-white/50 focus:border-cyan-400 focus:ring-cyan-400/20 backdrop-blur-sm"
                      placeholder="your@email.com"
                    />
                  </div>
                </div>
                <div>
                  <Label htmlFor="subject" className="text-white mb-2 block">
                    Subject
                  </Label>
                  <Input
                    id="subject"
                    className="bg-white/10 border-white/20 text-white placeholder:text-white/50 focus:border-cyan-400 focus:ring-cyan-400/20 backdrop-blur-sm"
                    placeholder="Project discussion"
                  />
                </div>
                <div>
                  <Label htmlFor="message" className="text-white mb-2 block">
                    Message
                  </Label>
                  <Textarea
                    id="message"
                    rows={5}
                    className="bg-white/10 border-white/20 text-white placeholder:text-white/50 focus:border-cyan-400 focus:ring-cyan-400/20 backdrop-blur-sm resize-none"
                    placeholder="Tell me about your project..."
                  />
                </div>
                <Button className="w-full bg-gradient-to-r from-cyan-500 to-purple-500 hover:from-cyan-600 hover:to-purple-600 text-white py-3 rounded-full font-semibold transform hover:scale-105 transition-all duration-300 shadow-[0_0_30px_rgba(34,211,238,0.3)]">
                  <Send className="w-5 h-5 mr-2" />
                  Send Message
                </Button>
              </form>
            </div>
          </div>
        </div>
      </section>

      {/* Footer */}
      <footer className="py-8 border-t border-cyan-500/20 backdrop-blur-sm bg-slate-900/50">
        <div className="container mx-auto px-4">
          <div className="flex flex-col md:flex-row justify-between items-center">
            <div className="text-center md:text-left mb-4 md:mb-0">
              <p className="text-white/60">© 2024 Alex Chen. Crafted with ❤️ and lots of ☕</p>
            </div>
            <div className="flex space-x-6">
              {[
                { icon: Github, href: "#", color: "hover:text-purple-400" },
                { icon: Linkedin, href: "#", color: "hover:text-blue-400" },
                { icon: Mail, href: "#", color: "hover:text-cyan-400" },
              ].map(({ icon: Icon, href, color }, index) => (
                <a
                  key={index}
                  href={href}
                  className={`text-white/60 ${color} transform hover:scale-125 transition-all duration-300 hover:drop-shadow-[0_0_10px_currentColor]`}
                >
                  <Icon className="w-5 h-5" />
                </a>
              ))}
            </div>
          </div>
        </div>
      </footer>

      {/* Scroll to Top Button */}
      {showScrollTop && (
        <Button
          onClick={scrollToTop}
          className="fixed bottom-8 right-8 z-50 bg-gradient-to-r from-cyan-500 to-purple-500 hover:from-cyan-600 hover:to-purple-600 rounded-full p-3 shadow-[0_0_30px_rgba(34,211,238,0.5)] hover:scale-110 transition-all duration-300"
        >
          <ChevronUp className="w-6 h-6" />
        </Button>
      )}
    </div>
  )
}
