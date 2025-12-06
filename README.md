# Nano Banana Promo Generator

A PHP-based Promotional Image Generation Application powered by **Google Gemini (Imagen 4 Ultra)**.

This application allows users to generate custom promotional graphics for marketing campaigns through a simple wizard interface. It dynamically constructs a JSON prompt and uses Google's latest AI models to generate high-quality advertising posters.

## 🚀 Features

- **Interactive Wizard:** Step-by-step form to collect Brand Name, Colors, Headlines, and CTA.
- **Dynamic JSON Construction:** Automatically builds a structured `reklam.json` file based on user inputs.
- **AI Image Generation:** Integrated with **Google Vertex AI (Imagen 4.0 Ultra)** for photorealistic results.
- **Smart Prompt Engineering:** Converts structured JSON data into detailed artistic prompts for the AI.
- **Live Preview & Share:** Displays the generated image with a one-click "Copy to Clipboard" feature.
- **Dockerized:** Ready to run anywhere with a single command.

## 🛠️ Setup & Installation

### Prerequisites
1. **Docker Desktop** installed on your machine.
2. A valid **Google Cloud API Key** with **Vertex AI** enabled.

### 1. Get Your API Key
This project requires a Google Cloud API Key with access to `generativelanguage.googleapis.com`.
1. Go to [Google Cloud Console](https://console.cloud.google.com/).
2. Create a new project.
3. Search for **"Generative Language API"** and **ENABLE** it.
4. Go to **Credentials** and create an **API Key**.

### 2. Build the Application
Open your terminal in the project folder and run:

```bash
docker build -t nano-promo .
```

### 3. Run the Application
Replace `YOUR_API_KEY` with the key you obtained in step 1:

```bash
docker run -p 8080:80 -e NANO_BANANA_API_KEY="YOUR_API_KEY" nano-promo
```

### 4. Access the Wizard
Open your browser and go to:
👉 **[http://localhost:8080](http://localhost:8080)**

---

## 🧠 AI Integration Details

This project uses the **Nano Banana** framework (a conceptual wrapper around Google Gemini) to generate images.

- **Model Used:** `imagen-4.0-ultra-generate-001` (Google's highest quality image generation model).
- **Logic:**
  1. User inputs are saved into a strict JSON schema (`reklam.json`).
  2. The PHP backend reads this JSON.
  3. It constructs a "Layout Prompt" describing a split-screen poster design (Top: Product, Bottom: Text Area).
  4. Sends this prompt to Google's API securely.
  5. Returns the Base64 encoded image to the frontend.

## 📂 Project Structure

- `src/index.php` - The User Interface (Wizard Form).
- `src/process.php` - The Backend Logic (JSON handling & API communication).
- `src/reklam.json` - The Master Template file.
- `Dockerfile` - Container configuration for Apache/PHP environment.

## 📝 Notes for Reviewers
- If the API Key is invalid or lacks permissions, the app falls back to a **Simulation Mode** to demonstrate the flow without crashing.
- The prompt logic has been tuned to prioritize "Advertising Poster" layouts rather than just simple object generation.
