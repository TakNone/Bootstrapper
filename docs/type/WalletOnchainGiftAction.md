# WalletOnchainGiftAction

**Layer** : 237

```tl
walletOnchainGiftActionBuy#f932b52d = WalletOnchainGiftAction;
walletOnchainGiftActionDelist#9a082f8e = WalletOnchainGiftAction;
walletOnchainGiftActionChangePrice#480a59bd flags:# old_price:flags.0?long new_price:long = WalletOnchainGiftAction;
walletOnchainGiftActionOfferCreate#e50fd20e flags:# offer_address:string counterparty_address:flags.0?string price:long amount:long service_fee:long expires_at:flags.1?int = WalletOnchainGiftAction;
walletOnchainGiftActionOfferAccept#f4d60e48 flags:# buyer:flags.0?true offer_address:string counterparty_address:string price:long service_fee:long = WalletOnchainGiftAction;
walletOnchainGiftActionOfferCancel#65c8b78d flags:# offer_address:string counterparty_address:flags.0?string price:flags.1?long refund_amount:long fine:flags.2?long = WalletOnchainGiftAction;
walletOnchainGiftActionOfferDecline#c5a854ec flags:# offer_address:string counterparty_address:flags.0?string price:flags.1?long refund_amount:long = WalletOnchainGiftAction;
walletOnchainGiftActionOfferExpire#da858ed0 flags:# offer_address:string counterparty_address:flags.0?string price:flags.1?long refund_amount:long = WalletOnchainGiftAction;
```

---

## Constructors

| Constructor | Description |
| :---: | :--- |
| [**walletOnchainGiftActionBuy**](constructor/walletOnchainGiftActionBuy) | NOTHING |
| [**walletOnchainGiftActionDelist**](constructor/walletOnchainGiftActionDelist) | NOTHING |
| [**walletOnchainGiftActionChangePrice**](constructor/walletOnchainGiftActionChangePrice) | NOTHING |
| [**walletOnchainGiftActionOfferCreate**](constructor/walletOnchainGiftActionOfferCreate) | NOTHING |
| [**walletOnchainGiftActionOfferAccept**](constructor/walletOnchainGiftActionOfferAccept) | NOTHING |
| [**walletOnchainGiftActionOfferCancel**](constructor/walletOnchainGiftActionOfferCancel) | NOTHING |
| [**walletOnchainGiftActionOfferDecline**](constructor/walletOnchainGiftActionOfferDecline) | NOTHING |
| [**walletOnchainGiftActionOfferExpire**](constructor/walletOnchainGiftActionOfferExpire) | NOTHING |