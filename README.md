# Hunter Reborn – API

**Provided by CreCraft Studios**

Hunter Reborn is a community-driven preservation project focused on bringing the original theHunter Classic experience back to life.

This repository contains the **backend API server** for Hunter Reborn. It provides API endpoints for the Hunter Reborn website, including website and account-related services.

**This repository does not contain the Hunter Reborn Game Server.**

---

## Project Architecture

Hunter Reborn is separated into independently maintained components.

| Component | Description |
|---|---|
| [Hunter Reborn Website](https://github.com/CreCraft-Studios/HunterReborn-Website) | Static frontend website. |
| **Hunter Reborn API** | Backend API responsible for website and account-related services (this repository). |
| [Hunter Reborn Game Server](https://github.com/CreCraft-Studios/HunterReborn-Gameserver) | Backend services responsible for communicating with the original theHunter Classic game client and providing game functionality. |
| [Hunter Reborn Launcher](https://github.com/CreCraft-Studios/HunterRebornLauncher) | Windows application used to launch and connect the original game client. |
| [Hunter Reborn News](https://github.com/CreCraft-Studios/HunterReborn) | Hosts the JSON files used by the news window. |

Each component has its own repository and serves a separate purpose.

**Important:** Cloning this repository alone will not provide a complete, operational Hunter Reborn installation. The corresponding services must be configured and available for functionality that depends on them.

---

## Installation and Configuration

The Hunter Reborn API is designed to run as a Docker container. A prebuilt Docker image is available through GitHub Container Registry.

### Environment Variables

Before running the API, you must configure its environment variables.

An example configuration is provided in `.env.example`.

Use this file as a reference when creating your own environment configuration. Make sure all required variables are populated with values appropriate for your deployment.

### Docker Deployment (Recommended)

The Hunter Reborn API is designed to run using Docker. Prebuilt images are published through GitHub Container Registry (GHCR).

**Pull the latest image:**

```bash
docker pull ghcr.io/crecraft-studios/hunterreborn-api:latest
```

#### Environment Configuration

Before starting the container, create an environment configuration file using `.env.example` as a reference.

All required environment variables must be configured before the API can operate correctly.

Pay particular attention to:

- **Database Configuration:** Connection details for your MySQL database.
- **Game Server Connection:** Authentication and connection settings shared with your Hunter Reborn Game Server.
- **JWT Configuration:** Private and public keys used for token signing and verification.
- **Domain Configuration:** The public domains used by your frontend, API and static server.
- **HMAC Configuration:** A persistent secret key used for HMAC operations.

Google authentication is optional and can be left unconfigured if it is not being used.

#### CORS Configuration

You must also configure the API to allow requests from your frontend website.

Locate:

`public/json/.chtaccess`

Find the following directive:

```apache
Header set Access-Control-Allow-Origin "https://hunterreborn.crecraftstudios.com"
```

Replace the domain with the URL of your own Hunter Reborn frontend website.

It is recommended that you mount this file as a Docker volume so your CORS configuration persists when updating the Docker image.

### Manual Deployment (Without Docker)

If you choose to host the API without Docker, you will need to manually configure the application files as required by your hosting environment.

You must still:

- Configure all required environment variables using `.env.example` as a reference.
- Update `public/json/.chtaccess` with your frontend website's domain.
- Ensure the API has access to all required services and dependencies.
- Configure your hosting environment to serve the API correctly.

Docker is recommended because it provides a more consistent deployment environment and reduces the amount of manual configuration required.

---

## Licensing

Hunter Reborn API is open source and licensed under the **GNU Affero General Public License v3.0 (AGPL-3.0)**.

You are free to use, modify, and redistribute this software in accordance with the terms of the licence.

If you modify the software and make it available to users over a network, you must make the corresponding source code available to those users in accordance with the AGPL-3.0.

Third-party libraries and dependencies may be distributed under their own respective licences. Their original licence files and applicable copyright notices are retained alongside their respective libraries.

See the `LICENSE` file in the repository root for the full licence terms.

---

**Hunter Reborn – Provided by CreCraft Studios**