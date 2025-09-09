
# OlevixRadio

Interactive and mobile-friendly website for streaming live radio broadcasts that uses Azuracast.

## Project Description

OlevixRadio is a web application designed to provide an engaging and accessible platform for listening to live radio broadcasts. It leverages Azuracast, a self-hosted web radio management suite, as its backend to manage and stream radio content. The primary goal of OlevixRadio is to offer a seamless user experience across various devices, ensuring that users can easily tune in to their favorite radio stations from anywhere. The application aims to provide a modern, intuitive interface that enhances the listening experience, making it easy for users to discover and enjoy their favorite radio content.

## Features

*   **Mobile Responsiveness:** The website is designed to be fully responsive, providing an optimal viewing experience on desktops, tablets, and smartphones.
*   **Interactive Elements:** Engaging user interface elements enhance the listening experience, such as live track updates and social sharing options.
*   **Azuracast Integration:** Seamless integration with Azuracast for managing radio streams, station metadata, and playlists. This allows for dynamic updates and real-time information display.
*   **Live Streaming:** Provides low-latency live audio streaming, ensuring minimal delay between the broadcast and the listener.
*   **User-Friendly Interface:** Easy navigation and intuitive controls for listening to radio stations.

## Installation/Setup

To set up OlevixRadio for development or deployment, follow these steps:

1.  **Prerequisites:**
    *   Node.js and npm installed on your machine.  (>= 16.0)
    *   An instance of Azuracast set up and running, with at least one radio station configured.
    > *   Ensure your Azuracast instance is accessible via a URL (e.g., `https://radio.example.com`).

2.  **Clone the repository:**
    *   Clone the repo in your designated folder using "git clone https://github.com/darkness-38/OlevixRadio"

3.  **Enter your information:**
    *   Fill in proxy files with your credenticals you got from AzuraCast. (Like your API or URI)

## Starting

To start the project, follow these steps:

1.  **AzuraCast**
    *   Be sure that you have an AzuraCast radio station up and running.
  
2.  **Tunnelling**
    *   If you are going to open this project to the internet, you will need to tunnel port 80 using any tunnelling software, if you are not going to publish this to the internet, you can skip this step and use "localhost:80" link for proxy files.

3.  **Launching**
    *   To launch the project, simply open the html file after you filled the proxy files with your info.
