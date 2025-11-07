// Function to translate content
function translateContent() {
    // Get the content to be translated
    const contentToTranslate = document.getElementById('content').textContent;
    
    // Detect the current language
    const sourceLanguage = 'en'; // Assuming English is the source language

    // Define target language
    const targetLanguage = document.documentElement.lang; // Assuming the target language is set elsewhere

    // Call Google Translate API
    googleTranslateElementInit(sourceLanguage, targetLanguage, contentToTranslate);
}