# Cryptocurrency Price API

Lightweight PHP API for extracting real‑time cryptocurrency prices from tgju.org.

This API scrapes crypto market data and returns it as a clean JSON response.
It is designed to be simple, fast, and easy to integrate into other systems.

--------------------------------------------------

Author

Mehdi Allahverdi
Developer & Software Engineer

Email: mdiall.offical@gmail.com

Developed by Lernida

Website: https://lernida.ir
Telegram: https://t.me/lernida

--------------------------------------------------

Features

- Simple REST API
- Lightweight PHP implementation
- JSON formatted responses
- Fast scraping system
- Cache support for faster responses
- Easy integration with any backend or frontend
- Multiple cryptocurrency support

--------------------------------------------------

Installation

1. Upload the project to your server
2. Make sure PHP is enabled on your server
3. Access the API endpoint from your browser or application

Example:

https://yourdomain.com/api.php?n=crypto-bitcoin

--------------------------------------------------

API Usage

Request

GET /api.php?n={crypto_slug}

Example

/api.php?n=crypto-bitcoin

Multiple coins

/api.php?n=crypto-bitcoin,crypto-ethereum,crypto-tron

--------------------------------------------------

Example Response

{
  "success": true,
  "message": "OK",
  "data": {
    "crypto-bitcoin": {
      "name": "Bitcoin",
      "unic-name": "BTC",
      "usdt-price": "65000",
      "rial-price": "3500000000",
      "range": "+2.5%",
      "update": "1min"
    }
  }
}

--------------------------------------------------

Supported Crypto Slugs

The API only accepts the following cryptocurrency identifiers:

crypto-bitcoin
crypto-ethereum
crypto-tether
crypto-bnb
crypto-xrp
crypto-usd-coin
crypto-solana
crypto-tron
crypto-dogecoin
crypto-hyperliquid
crypto-cardano
crypto-zcash
crypto-unus-sed-leo
crypto-monero
crypto-chainlink
crypto-toncoin
crypto-canton-network
crypto-stellar
crypto-multi-collateral-dai
crypto-sui
crypto-litecoin
crypto-usd1
crypto-avalanche
crypto-memecore
crypto-hedera
crypto-ethena-usde
crypto-shiba-inu
crypto-global-dollar-usdg
crypto-paypal-usd
crypto-cronos
crypto-bittensor
crypto-tether-gold
crypto-uniswap
crypto-polkadot-new
crypto-pax-gold
crypto-mantle
crypto-world-liberty-financial-wlfi
crypto-near-protocol
crypto-ondo-finance
crypto-okb
crypto-aster
crypto-internet-computer
crypto-sky
crypto-pepe
crypto-ripple-usd
crypto-aave
crypto-ethereum-classic

Requests using other values will return "Not Found".

--------------------------------------------------

Project Structure

crypto-api
│
├── index.php
├── README.md
└── cache_crypto.json

--------------------------------------------------

License

MIT License

You are free to use, modify, and distribute this software with attribution.

--------------------------------------------------

Notes

This API works by scraping public data from tgju.org.
If the website structure changes, the scraper may require updates.

--------------------------------------------------

Contributing

Pull requests and improvements are welcome.
