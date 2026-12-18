
# Methods

---

##### invokeAfterMsg

:link: [*Invokes a query after successful completion of one of the previous queries*](method/invokeAfterMsg)

---

##### invokeAfterMsgs

:link: [*Invokes a query after a successful completion of previous queries*](method/invokeAfterMsgs)

---

##### initConnection

:link: [*Initialize connection*](method/initConnection)

---

##### invokeWithLayer

:link: [*Invoke the specified query using the specified API layer*](method/invokeWithLayer)

---

##### invokeWithoutUpdates

:link: [*Invoke a request without subscribing the used connection for updates \(this is enabled by default for file queries\)*](method/invokeWithoutUpdates)

---

##### invokeWithMessagesRange

:link: [*Invoke with the given message range*](method/invokeWithMessagesRange)

---

##### invokeWithTakeout

:link: [*Invoke a method within a takeout session, see here &raquo; for more info*](method/invokeWithTakeout)

---

##### invokeWithBusinessConnection

:link: [*Invoke a method using a Telegram Business Bot connection, see here &raquo; for more info, including a list of the methods that can be wrapped in this constructor*](method/invokeWithBusinessConnection)

---

##### invokeWithGooglePlayIntegrity

:link: [*Official clients only, invoke with Google Play Integrity token*](method/invokeWithGooglePlayIntegrity)

---

##### invokeWithApnsSecret

:link: [*Official clients only, invoke with Apple push verification*](method/invokeWithApnsSecret)

---

##### invokeWithReCaptcha

:link: [*Official clients only: re\-execute a method call that required reCAPTCHA verification via a RECAPTCHA\_CHECK\_%s\_\_%s, where the first placeholder is the action, and the second one is the reCAPTCHA key ID*](method/invokeWithReCaptcha)

---

##### auth sendCode

:link: [*Send the verification code for login*](method/auth.sendCode)

---

##### auth signUp

:link: [*Registers a validated phone number in the system*](method/auth.signUp)

---

##### auth signIn

:link: [*Signs in a user with a validated phone number*](method/auth.signIn)

---

##### auth logOut

:link: [*Logs out the user*](method/auth.logOut)

---

##### auth resetAuthorizations

:link: [*Terminates all user&#039;s authorized sessions except for the current one*](method/auth.resetAuthorizations)

---

##### auth exportAuthorization

:link: [*Returns data for copying authorization to another data\-center*](method/auth.exportAuthorization)

---

##### auth importAuthorization

:link: [*Logs in a user using a key transmitted from his native data\-center*](method/auth.importAuthorization)

---

##### auth bindTempAuthKey

:link: [*Binds a temporary authorization key temp\_auth\_key\_id to the permanent authorization key perm\_auth\_key\_id*](method/auth.bindTempAuthKey)

---

##### auth importBotAuthorization

:link: [*Login as a bot*](method/auth.importBotAuthorization)

---

##### auth checkPassword

:link: [*Try logging to an account protected by a 2FA password*](method/auth.checkPassword)

---

##### auth requestPasswordRecovery

:link: [*Request recovery code of a 2FA password, only for accounts with a recovery email configured*](method/auth.requestPasswordRecovery)

---

##### auth recoverPassword

:link: [*Reset the 2FA password using the recovery code sent using auth\.requestPasswordRecovery*](method/auth.recoverPassword)

---

##### auth resendCode

:link: [*Resend the login code via another medium, the phone code type is determined by the return value of the previous auth\.sendCode/auth\.resendCode: see login for more info*](method/auth.resendCode)

---

##### auth cancelCode

:link: [*Cancel the login verification code*](method/auth.cancelCode)

---

##### auth dropTempAuthKeys

:link: [*Delete all temporary authorization keys except for the ones specified*](method/auth.dropTempAuthKeys)

---

##### auth exportLoginToken

:link: [*Generate a login token, for login via QR code\.
The generated login token should be encoded using base64url, then shown as a tg://login?token=base64encodedtoken deep link &raquo; in the QR code*](method/auth.exportLoginToken)

---

##### auth importLoginToken

:link: [*Login using a redirected login token, generated in case of DC mismatch during QR code login*](method/auth.importLoginToken)

---

##### auth acceptLoginToken

:link: [*Accept QR code login token, logging in the app that generated it*](method/auth.acceptLoginToken)

---

##### auth checkRecoveryPassword

:link: [*Check if the 2FA recovery code sent using auth\.requestPasswordRecovery is valid, before passing it to auth\.recoverPassword*](method/auth.checkRecoveryPassword)

---

##### auth importWebTokenAuthorization

:link: [*Login by importing an authorization token*](method/auth.importWebTokenAuthorization)

---

##### auth requestFirebaseSms

:link: [*Request an SMS code via Firebase*](method/auth.requestFirebaseSms)

---

##### auth resetLoginEmail

:link: [*Reset the login email &raquo;*](method/auth.resetLoginEmail)

---

##### auth reportMissingCode

:link: [*Official apps only, reports that the SMS authentication code wasn&#039;t delivered*](method/auth.reportMissingCode)

---

##### auth checkPaidAuth

:link: [*Checks the status of a login payment*](method/auth.checkPaidAuth)

---

##### auth initPasskeyLogin

:link: [*Initialize login with a passkey over an unauthenticated connection, see here &raquo; for more info*](method/auth.initPasskeyLogin)

---

##### auth finishPasskeyLogin

:link: [*Complete login with a passkey over an unauthenticated connection, see here &raquo; for more info*](method/auth.finishPasskeyLogin)

---

##### auth cancelWebTokenAuthorization

:link: [*NOTHING*](method/auth.cancelWebTokenAuthorization)

---

##### auth initFirebasePnvLogin

:link: [*NOTHING*](method/auth.initFirebasePnvLogin)

---

##### auth finishFirebasePnvLogin

:link: [*NOTHING*](method/auth.finishFirebasePnvLogin)

---

##### auth firebasePnvSignUp

:link: [*NOTHING*](method/auth.firebasePnvSignUp)

---

##### account registerDevice

:link: [*Register device to receive PUSH notifications*](method/account.registerDevice)

---

##### account unregisterDevice

:link: [*Deletes a device by its token, stops sending PUSH\-notifications to it*](method/account.unregisterDevice)

---

##### account updateNotifySettings

:link: [*Edits notification settings from a given user/group, from all users/all groups*](method/account.updateNotifySettings)

---

##### account getNotifySettings

:link: [*Gets current notification settings for a given user/group, from all users/all groups*](method/account.getNotifySettings)

---

##### account resetNotifySettings

:link: [*Resets all notification settings from users and groups*](method/account.resetNotifySettings)

---

##### account updateProfile

:link: [*Updates user profile*](method/account.updateProfile)

---

##### account updateStatus

:link: [*Updates online user status*](method/account.updateStatus)

---

##### account getWallPapers

:link: [*Returns a list of available wallpapers*](method/account.getWallPapers)

---

##### account reportPeer

:link: [*Report a peer for violation of telegram&#039;s Terms of Service*](method/account.reportPeer)

---

##### account checkUsername

:link: [*Validates a username and checks availability*](method/account.checkUsername)

---

##### account updateUsername

:link: [*Changes username for the current user*](method/account.updateUsername)

---

##### account getPrivacy

:link: [*Get privacy settings of current account*](method/account.getPrivacy)

---

##### account setPrivacy

:link: [*Change privacy settings of current account*](method/account.setPrivacy)

---

##### account deleteAccount

:link: [*Delete the user&#039;s account from the telegram servers*](method/account.deleteAccount)

---

##### account getAccountTTL

:link: [*Get days to live of account*](method/account.getAccountTTL)

---

##### account setAccountTTL

:link: [*Set account self\-destruction period*](method/account.setAccountTTL)

---

##### account sendChangePhoneCode

:link: [*Verify a new phone number to associate to the current account*](method/account.sendChangePhoneCode)

---

##### account changePhone

:link: [*Change the phone number of the current account*](method/account.changePhone)

---

##### account updateDeviceLocked

:link: [*When client\-side passcode lock feature is enabled, will not show message texts in incoming PUSH notifications*](method/account.updateDeviceLocked)

---

##### account getAuthorizations

:link: [*Get logged\-in sessions*](method/account.getAuthorizations)

---

##### account resetAuthorization

:link: [*Log out an active authorized session by its hash*](method/account.resetAuthorization)

---

##### account getPassword

:link: [*Obtain configuration for two\-factor authorization with password*](method/account.getPassword)

---

##### account getPasswordSettings

:link: [*Get private info associated to the password info \(recovery email, telegram passport info &amp; so on\)*](method/account.getPasswordSettings)

---

##### account updatePasswordSettings

:link: [*Set a new 2FA password*](method/account.updatePasswordSettings)

---

##### account sendConfirmPhoneCode

:link: [*Send confirmation code to cancel account deletion, for more info click here &raquo;*](method/account.sendConfirmPhoneCode)

---

##### account confirmPhone

:link: [*Confirm a phone number to cancel account deletion, for more info click here &raquo;*](method/account.confirmPhone)

---

##### account getTmpPassword

:link: [*Get temporary payment password*](method/account.getTmpPassword)

---

##### account getWebAuthorizations

:link: [*Get web login widget authorizations*](method/account.getWebAuthorizations)

---

##### account resetWebAuthorization

:link: [*Log out an active web telegram login session*](method/account.resetWebAuthorization)

---

##### account resetWebAuthorizations

:link: [*Reset all active web telegram login sessions*](method/account.resetWebAuthorizations)

---

##### account getAllSecureValues

:link: [*Get all saved Telegram Passport documents, for more info see the passport docs &raquo;*](method/account.getAllSecureValues)

---

##### account getSecureValue

:link: [*Get saved Telegram Passport document, for more info see the passport docs &raquo;*](method/account.getSecureValue)

---

##### account saveSecureValue

:link: [*Securely save Telegram Passport document, for more info see the passport docs &raquo;*](method/account.saveSecureValue)

---

##### account deleteSecureValue

:link: [*Delete stored Telegram Passport documents, for more info see the passport docs &raquo;*](method/account.deleteSecureValue)

---

##### account getAuthorizationForm

:link: [*Returns a Telegram Passport authorization form for sharing data with a service*](method/account.getAuthorizationForm)

---

##### account acceptAuthorization

:link: [*Sends a Telegram Passport authorization form, effectively sharing data with the service*](method/account.acceptAuthorization)

---

##### account sendVerifyPhoneCode

:link: [*Send the verification phone code for telegram passport*](method/account.sendVerifyPhoneCode)

---

##### account verifyPhone

:link: [*Verify a phone number for telegram passport*](method/account.verifyPhone)

---

##### account sendVerifyEmailCode

:link: [*Send an email verification code*](method/account.sendVerifyEmailCode)

---

##### account verifyEmail

:link: [*Verify an email address*](method/account.verifyEmail)

---

##### account initTakeoutSession

:link: [*Initialize a takeout session, see here &raquo; for more info*](method/account.initTakeoutSession)

---

##### account finishTakeoutSession

:link: [*Terminate a takeout session, see here &raquo; for more info*](method/account.finishTakeoutSession)

---

##### account confirmPasswordEmail

:link: [*Verify an email to use as 2FA recovery method*](method/account.confirmPasswordEmail)

---

##### account resendPasswordEmail

:link: [*Resend the code to verify an email to use as 2FA recovery method*](method/account.resendPasswordEmail)

---

##### account cancelPasswordEmail

:link: [*Cancel the code that was sent to verify an email to use as 2FA recovery method*](method/account.cancelPasswordEmail)

---

##### account getContactSignUpNotification

:link: [*Whether the user will receive notifications when contacts sign up*](method/account.getContactSignUpNotification)

---

##### account setContactSignUpNotification

:link: [*Toggle contact sign up notifications*](method/account.setContactSignUpNotification)

---

##### account getNotifyExceptions

:link: [*Returns list of chats with non\-default notification settings*](method/account.getNotifyExceptions)

---

##### account getWallPaper

:link: [*Get info about a certain wallpaper*](method/account.getWallPaper)

---

##### account uploadWallPaper

:link: [*Create and upload a new wallpaper*](method/account.uploadWallPaper)

---

##### account saveWallPaper

:link: [*Install/uninstall wallpaper*](method/account.saveWallPaper)

---

##### account installWallPaper

:link: [*Install wallpaper*](method/account.installWallPaper)

---

##### account resetWallPapers

:link: [*Delete all installed wallpapers, reverting to the default wallpaper set*](method/account.resetWallPapers)

---

##### account getAutoDownloadSettings

:link: [*Get media autodownload settings*](method/account.getAutoDownloadSettings)

---

##### account saveAutoDownloadSettings

:link: [*Change media autodownload settings*](method/account.saveAutoDownloadSettings)

---

##### account uploadTheme

:link: [*Upload theme*](method/account.uploadTheme)

---

##### account createTheme

:link: [*Create a theme*](method/account.createTheme)

---

##### account updateTheme

:link: [*Update theme*](method/account.updateTheme)

---

##### account saveTheme

:link: [*Save a theme*](method/account.saveTheme)

---

##### account installTheme

:link: [*Install a theme*](method/account.installTheme)

---

##### account getTheme

:link: [*Get theme information*](method/account.getTheme)

---

##### account getThemes

:link: [*Get installed themes*](method/account.getThemes)

---

##### account setContentSettings

:link: [*Set sensitive content settings \(for viewing or hiding NSFW content\)*](method/account.setContentSettings)

---

##### account getContentSettings

:link: [*Get sensitive content settings*](method/account.getContentSettings)

---

##### account getMultiWallPapers

:link: [*Get info about multiple wallpapers*](method/account.getMultiWallPapers)

---

##### account getGlobalPrivacySettings

:link: [*Get global privacy settings*](method/account.getGlobalPrivacySettings)

---

##### account setGlobalPrivacySettings

:link: [*Set global privacy settings*](method/account.setGlobalPrivacySettings)

---

##### account reportProfilePhoto

:link: [*Report a profile photo of a dialog*](method/account.reportProfilePhoto)

---

##### account resetPassword

:link: [*Initiate a 2FA password reset: can only be used if the user is already logged\-in, see here for more info &raquo;*](method/account.resetPassword)

---

##### account declinePasswordReset

:link: [*Abort a pending 2FA password reset, see here for more info &raquo;*](method/account.declinePasswordReset)

---

##### account getChatThemes

:link: [*Get all available chat themes &raquo;*](method/account.getChatThemes)

---

##### account setAuthorizationTTL

:link: [*Set time\-to\-live of current session*](method/account.setAuthorizationTTL)

---

##### account changeAuthorizationSettings

:link: [*Change settings related to a session*](method/account.changeAuthorizationSettings)

---

##### account getSavedRingtones

:link: [*Fetch saved notification sounds*](method/account.getSavedRingtones)

---

##### account saveRingtone

:link: [*Save or remove saved notification sound*](method/account.saveRingtone)

---

##### account uploadRingtone

:link: [*Upload notification sound, use account\.saveRingtone to convert it and add it to the list of saved notification sounds*](method/account.uploadRingtone)

---

##### account updateEmojiStatus

:link: [*Set an emoji status*](method/account.updateEmojiStatus)

---

##### account getDefaultEmojiStatuses

:link: [*Get a list of default suggested emoji statuses*](method/account.getDefaultEmojiStatuses)

---

##### account getRecentEmojiStatuses

:link: [*Get recently used emoji statuses*](method/account.getRecentEmojiStatuses)

---

##### account clearRecentEmojiStatuses

:link: [*Clears list of recently used emoji statuses*](method/account.clearRecentEmojiStatuses)

---

##### account reorderUsernames

:link: [*Reorder usernames associated with the currently logged\-in user*](method/account.reorderUsernames)

---

##### account toggleUsername

:link: [*Activate or deactivate a purchased fragment\.com username associated to the currently logged\-in user*](method/account.toggleUsername)

---

##### account getDefaultProfilePhotoEmojis

:link: [*Get a set of suggested custom emoji stickers that can be used as profile picture*](method/account.getDefaultProfilePhotoEmojis)

---

##### account getDefaultGroupPhotoEmojis

:link: [*Get a set of suggested custom emoji stickers that can be used as group picture*](method/account.getDefaultGroupPhotoEmojis)

---

##### account getAutoSaveSettings

:link: [*Get autosave settings*](method/account.getAutoSaveSettings)

---

##### account saveAutoSaveSettings

:link: [*Modify autosave settings*](method/account.saveAutoSaveSettings)

---

##### account deleteAutoSaveExceptions

:link: [*Clear all peer\-specific autosave settings*](method/account.deleteAutoSaveExceptions)

---

##### account invalidateSignInCodes

:link: [*Invalidate the specified login codes, see here &raquo; for more info*](method/account.invalidateSignInCodes)

---

##### account updateColor

:link: [*Update the accent color and background custom emoji &raquo; of the current account*](method/account.updateColor)

---

##### account getDefaultBackgroundEmojis

:link: [*Get a set of suggested custom emoji stickers that can be used in an accent color pattern*](method/account.getDefaultBackgroundEmojis)

---

##### account getChannelDefaultEmojiStatuses

:link: [*Get a list of default suggested channel emoji statuses*](method/account.getChannelDefaultEmojiStatuses)

---

##### account getChannelRestrictedStatusEmojis

:link: [*Returns fetch the full list of custom emoji IDs &raquo; that cannot be used in channel emoji statuses &raquo;*](method/account.getChannelRestrictedStatusEmojis)

---

##### account updateBusinessWorkHours

:link: [*Specify a set of Telegram Business opening hours\.
This info will be contained in userFull\.business\_work\_hours*](method/account.updateBusinessWorkHours)

---

##### account updateBusinessLocation

:link: [*Businesses &raquo; may advertise their location using this method, see here &raquo; for more info*](method/account.updateBusinessLocation)

---

##### account updateBusinessGreetingMessage

:link: [*Set a list of Telegram Business greeting messages*](method/account.updateBusinessGreetingMessage)

---

##### account updateBusinessAwayMessage

:link: [*Set a list of Telegram Business away messages*](method/account.updateBusinessAwayMessage)

---

##### account updateConnectedBot

:link: [*Connect a business bot &raquo; to the current account, or to change the current connection settings*](method/account.updateConnectedBot)

---

##### account getConnectedBots

:link: [*List all currently connected business bots &raquo;*](method/account.getConnectedBots)

---

##### account getBotBusinessConnection

:link: [*Bots may invoke this method to re\-fetch the updateBotBusinessConnect constructor associated with a specific business connection\_id, see here &raquo; for more info on connected business bots\.
This is needed for example for freshly logged in bots that are receiving some updateBotNewBusinessMessage, etc\. updates because some users have already connected to the bot before it could login\.
In this case, the bot is receiving messages from the business connection, but it hasn&#039;t cached the associated updateBotBusinessConnect with info about the connection \(can it reply to messages? etc\.\) yet, and cannot receive the old ones because they were sent when the bot wasn&#039;t logged into the session yet\.
This method can be used to fetch info about a not\-yet\-cached business connection, and should not be invoked if the info is already cached or to fetch changes, as eventual changes will automatically be sent as new updateBotBusinessConnect updates to the bot using the usual update delivery methods &raquo;*](method/account.getBotBusinessConnection)

---

##### account updateBusinessIntro

:link: [*Set or remove the Telegram Business introduction &raquo;*](method/account.updateBusinessIntro)

---

##### account toggleConnectedBotPaused

:link: [*Pause or unpause a specific chat, temporarily disconnecting it from all business bots &raquo;*](method/account.toggleConnectedBotPaused)

---

##### account disablePeerConnectedBot

:link: [*Permanently disconnect a specific chat from all business bots &raquo; \(equivalent to specifying it in recipients\.exclude\_users during initial configuration with account\.updateConnectedBot &raquo;\); to reconnect of a chat disconnected using this method the user must reconnect the entire bot by invoking account\.updateConnectedBot &raquo;*](method/account.disablePeerConnectedBot)

---

##### account updateBirthday

:link: [*Update our birthday, see here &raquo; for more info*](method/account.updateBirthday)

---

##### account createBusinessChatLink

:link: [*Create a business chat deep link &raquo;*](method/account.createBusinessChatLink)

---

##### account editBusinessChatLink

:link: [*Edit a created business chat deep link &raquo;*](method/account.editBusinessChatLink)

---

##### account deleteBusinessChatLink

:link: [*Delete a business chat deep link &raquo;*](method/account.deleteBusinessChatLink)

---

##### account getBusinessChatLinks

:link: [*List all created business chat deep links &raquo;*](method/account.getBusinessChatLinks)

---

##### account resolveBusinessChatLink

:link: [*Resolve a business chat deep link &raquo;*](method/account.resolveBusinessChatLink)

---

##### account updatePersonalChannel

:link: [*Associate \(or remove\) a personal channel &raquo;, that will be listed on our personal profile page &raquo;*](method/account.updatePersonalChannel)

---

##### account toggleSponsoredMessages

:link: [*Disable or re\-enable Telegram ads for the current Premium account*](method/account.toggleSponsoredMessages)

---

##### account getReactionsNotifySettings

:link: [*Get the current reaction notification settings &raquo;*](method/account.getReactionsNotifySettings)

---

##### account setReactionsNotifySettings

:link: [*Change the reaction notification settings &raquo;*](method/account.setReactionsNotifySettings)

---

##### account getCollectibleEmojiStatuses

:link: [*Obtain a list of emoji statuses &raquo; for owned or hosted collectible gifts &raquo;*](method/account.getCollectibleEmojiStatuses)

---

##### account getPaidMessagesRevenue

:link: [*Get the number of stars we have received from the specified user thanks to paid messages &raquo;; the received amount will be equal to the sent amount multiplied by stars\_paid\_message\_commission\_permille divided by 1000*](method/account.getPaidMessagesRevenue)

---

##### account toggleNoPaidMessagesException

:link: [*Allow a user to send us messages without paying if paid messages &raquo; are enabled*](method/account.toggleNoPaidMessagesException)

---

##### account setMainProfileTab

:link: [*Changes the main profile tab of the current user, see here &raquo; for more info*](method/account.setMainProfileTab)

---

##### account saveMusic

:link: [*Adds or removes a song from the current user&#039;s profile see here &raquo; for more info on the music tab of the profile page*](method/account.saveMusic)

---

##### account getSavedMusicIds

:link: [*Fetch the full list of only the IDs of songs currently added to the profile, see here &raquo; for more info*](method/account.getSavedMusicIds)

---

##### account getUniqueGiftChatThemes

:link: [*Obtain all chat themes &raquo; associated to owned or hosted collectible gifts &raquo;*](method/account.getUniqueGiftChatThemes)

---

##### account initPasskeyRegistration

:link: [*Initialize passkey registration for the current account, see here &raquo; for more info on the full flow*](method/account.initPasskeyRegistration)

---

##### account registerPasskey

:link: [*Complete passkey registration for the current account, see here &raquo; for more info on the full flow*](method/account.registerPasskey)

---

##### account getPasskeys

:link: [*List the passkeys associated to the current account that can be used to log in, see here &raquo; for more info on passkeys*](method/account.getPasskeys)

---

##### account deletePasskey

:link: [*Delete a passkey associated to the current account, see here &raquo; for more info*](method/account.deletePasskey)

---

##### account confirmBotConnection

:link: [*NOTHING*](method/account.confirmBotConnection)

---

##### account getWebBrowserSettings

:link: [*NOTHING*](method/account.getWebBrowserSettings)

---

##### account updateWebBrowserSettings

:link: [*NOTHING*](method/account.updateWebBrowserSettings)

---

##### account toggleWebBrowserSettingsException

:link: [*NOTHING*](method/account.toggleWebBrowserSettingsException)

---

##### account deleteWebBrowserSettingsExceptions

:link: [*NOTHING*](method/account.deleteWebBrowserSettingsExceptions)

---

##### account requestSimBind

:link: [*NOTHING*](method/account.requestSimBind)

---

##### account confirmSimBind

:link: [*NOTHING*](method/account.confirmSimBind)

---

##### account requestSimBindOutbound

:link: [*NOTHING*](method/account.requestSimBindOutbound)

---

##### account confirmSimBindOutbound

:link: [*NOTHING*](method/account.confirmSimBindOutbound)

---

##### account getSimBindState

:link: [*NOTHING*](method/account.getSimBindState)

---

##### account reportSimState

:link: [*NOTHING*](method/account.reportSimState)

---

##### account reportSimBindDiagnostics

:link: [*NOTHING*](method/account.reportSimBindDiagnostics)

---

##### users getUsers

:link: [*Returns basic user info according to their identifiers*](method/users.getUsers)

---

##### users getFullUser

:link: [*Returns extended user info by ID*](method/users.getFullUser)

---

##### users setSecureValueErrors

:link: [*Notify the user that the sent passport data contains some errors The user will not be able to re\-submit their Passport data to you until the errors are fixed \(the contents of the field for which you returned the error must change\)*](method/users.setSecureValueErrors)

---

##### users getRequirementsToContact

:link: [*Check whether we can write to the specified users, used to implement bulk checks for Premium\-only messages &raquo; and paid messages &raquo;*](method/users.getRequirementsToContact)

---

##### users getSavedMusic

:link: [*Get songs pinned to the user&#039;s profile, see here &raquo; for more info*](method/users.getSavedMusic)

---

##### users getSavedMusicByID

:link: [*Check if the passed songs are still pinned to the user&#039;s profile, or refresh the file references of songs pinned on a user&#039;s profile see here &raquo; for more info*](method/users.getSavedMusicByID)

---

##### users suggestBirthday

:link: [*Suggest a birthday to another user, see here &raquo; for more info on birthdays in the API*](method/users.suggestBirthday)

---

##### contacts getContactIDs

:link: [*Get the telegram IDs of all contacts\.
Returns an array of Telegram user IDs for all contacts \(0 if a contact does not have an associated Telegram account or have hidden their account using privacy settings\)*](method/contacts.getContactIDs)

---

##### contacts getStatuses

:link: [*Use this method to obtain the online statuses of all contacts with an accessible Telegram account*](method/contacts.getStatuses)

---

##### contacts getContacts

:link: [*Returns the current user&#039;s contact list*](method/contacts.getContacts)

---

##### contacts importContacts

:link: [*Imports contacts: saves a full list on the server, adds already registered contacts to the contact list, returns added contacts and their info*](method/contacts.importContacts)

---

##### contacts deleteContacts

:link: [*Deletes several contacts from the list*](method/contacts.deleteContacts)

---

##### contacts deleteByPhones

:link: [*Delete contacts by phone number*](method/contacts.deleteByPhones)

---

##### contacts block

:link: [*Adds a peer to a blocklist, see here &raquo; for more info*](method/contacts.block)

---

##### contacts unblock

:link: [*Deletes a peer from a blocklist, see here &raquo; for more info*](method/contacts.unblock)

---

##### contacts getBlocked

:link: [*Returns the list of blocked users*](method/contacts.getBlocked)

---

##### contacts search

:link: [*Returns users found by username substring*](method/contacts.search)

---

##### contacts resolveUsername

:link: [*Resolve a @username to get peer info*](method/contacts.resolveUsername)

---

##### contacts getTopPeers

:link: [*Get most used peers*](method/contacts.getTopPeers)

---

##### contacts resetTopPeerRating

:link: [*Reset rating of top peer*](method/contacts.resetTopPeerRating)

---

##### contacts resetSaved

:link: [*Removes all contacts without an associated Telegram account*](method/contacts.resetSaved)

---

##### contacts getSaved

:link: [*Get all contacts, requires a takeout session, see here &raquo; for more info*](method/contacts.getSaved)

---

##### contacts toggleTopPeers

:link: [*Enable/disable top peers*](method/contacts.toggleTopPeers)

---

##### contacts addContact

:link: [*Add an existing telegram user as contact*](method/contacts.addContact)

---

##### contacts acceptContact

:link: [*If the add contact action bar is active, add that user as contact*](method/contacts.acceptContact)

---

##### contacts getLocated

:link: [*Get users and geochats near you, see here &raquo; for more info*](method/contacts.getLocated)

---

##### contacts blockFromReplies

:link: [*Stop getting notifications about discussion replies of a certain user in @replies*](method/contacts.blockFromReplies)

---

##### contacts resolvePhone

:link: [*Resolve a phone number to get user info, if their privacy settings allow it*](method/contacts.resolvePhone)

---

##### contacts exportContactToken

:link: [*Generates a temporary profile link for the currently logged\-in user*](method/contacts.exportContactToken)

---

##### contacts importContactToken

:link: [*Obtain user info from a temporary profile link*](method/contacts.importContactToken)

---

##### contacts editCloseFriends

:link: [*Edit the close friends list, see here &raquo; for more info*](method/contacts.editCloseFriends)

---

##### contacts setBlocked

:link: [*Replace the contents of an entire blocklist, see here for more info &raquo;*](method/contacts.setBlocked)

---

##### contacts getBirthdays

:link: [*Fetch all users with birthdays that fall within \+1/\-1 days, relative to the current day: this method should be invoked by clients every 6\-8 hours, and if the result is non\-empty, it should be used to appropriately update locally cached birthday information in user\.birthday*](method/contacts.getBirthdays)

---

##### contacts getSponsoredPeers

:link: [*Obtain a list of sponsored peer search results for a given query*](method/contacts.getSponsoredPeers)

---

##### contacts updateContactNote

:link: [*Update the private note associated to a contact; see here &raquo; for more info*](method/contacts.updateContactNote)

---

##### contacts exportNoPaidMessagesToken

:link: [*NOTHING*](method/contacts.exportNoPaidMessagesToken)

---

##### contacts importNoPaidMessagesToken

:link: [*NOTHING*](method/contacts.importNoPaidMessagesToken)

---

##### messages getMessages

:link: [*Returns the list of messages by their IDs*](method/messages.getMessages)

---

##### messages getDialogs

:link: [*Returns the current user dialog list*](method/messages.getDialogs)

---

##### messages getHistory

:link: [*Returns the message history in a peer*](method/messages.getHistory)

---

##### messages search

:link: [*Search for messages*](method/messages.search)

---

##### messages readHistory

:link: [*Marks message history as read*](method/messages.readHistory)

---

##### messages deleteHistory

:link: [*Deletes communication history*](method/messages.deleteHistory)

---

##### messages deleteMessages

:link: [*Deletes messages by their identifiers*](method/messages.deleteMessages)

---

##### messages receivedMessages

:link: [*Confirms receipt of messages by a client, cancels PUSH\-notification sending*](method/messages.receivedMessages)

---

##### messages setTyping

:link: [*Sends a current user typing event \(see SendMessageAction for all event types\) to a conversation partner or group*](method/messages.setTyping)

---

##### messages sendMessage

:link: [*Sends a message to a chat*](method/messages.sendMessage)

---

##### messages sendMedia

:link: [*Send a media*](method/messages.sendMedia)

---

##### messages forwardMessages

:link: [*Forwards messages by their IDs*](method/messages.forwardMessages)

---

##### messages reportSpam

:link: [*Report a new incoming chat for spam, if the peer settings of the chat allow us to do that*](method/messages.reportSpam)

---

##### messages getPeerSettings

:link: [*Get peer settings*](method/messages.getPeerSettings)

---

##### messages report

:link: [*Report a message in a chat for violation of telegram&#039;s Terms of Service*](method/messages.report)

---

##### messages getChats

:link: [*Returns chat basic info on their IDs*](method/messages.getChats)

---

##### messages getFullChat

:link: [*Get full info about a basic group*](method/messages.getFullChat)

---

##### messages editChatTitle

:link: [*Changes chat name and sends a service message on it*](method/messages.editChatTitle)

---

##### messages editChatPhoto

:link: [*Changes chat photo and sends a service message on it*](method/messages.editChatPhoto)

---

##### messages addChatUser

:link: [*Adds a user to a chat and sends a service message on it*](method/messages.addChatUser)

---

##### messages deleteChatUser

:link: [*Deletes a user from a chat and sends a service message on it*](method/messages.deleteChatUser)

---

##### messages createChat

:link: [*Creates a new chat*](method/messages.createChat)

---

##### messages getDhConfig

:link: [*Returns configuration parameters for Diffie\-Hellman key generation\. Can also return a random sequence of bytes of required length*](method/messages.getDhConfig)

---

##### messages requestEncryption

:link: [*Sends a request to start a secret chat to the user*](method/messages.requestEncryption)

---

##### messages acceptEncryption

:link: [*Confirms creation of a secret chat*](method/messages.acceptEncryption)

---

##### messages discardEncryption

:link: [*Cancels a request for creation and/or delete info on secret chat*](method/messages.discardEncryption)

---

##### messages setEncryptedTyping

:link: [*Send typing event by the current user to a secret chat*](method/messages.setEncryptedTyping)

---

##### messages readEncryptedHistory

:link: [*Marks message history within a secret chat as read*](method/messages.readEncryptedHistory)

---

##### messages sendEncrypted

:link: [*Sends a text message to a secret chat*](method/messages.sendEncrypted)

---

##### messages sendEncryptedFile

:link: [*Sends a message with a file attachment to a secret chat*](method/messages.sendEncryptedFile)

---

##### messages sendEncryptedService

:link: [*Sends a service message to a secret chat*](method/messages.sendEncryptedService)

---

##### messages receivedQueue

:link: [*Confirms receipt of messages in a secret chat by client, cancels push notifications\.
The method returns a list of random\_ids of messages for which push notifications were cancelled*](method/messages.receivedQueue)

---

##### messages reportEncryptedSpam

:link: [*Report a secret chat for spam*](method/messages.reportEncryptedSpam)

---

##### messages readMessageContents

:link: [*Notifies the sender about the recipient having listened a voice message or watched a video, emitting an updateReadMessagesContents*](method/messages.readMessageContents)

---

##### messages getStickers

:link: [*Get stickers by emoji*](method/messages.getStickers)

---

##### messages getAllStickers

:link: [*Get all installed stickers*](method/messages.getAllStickers)

---

##### messages getWebPagePreview

:link: [*Get preview of webpage*](method/messages.getWebPagePreview)

---

##### messages exportChatInvite

:link: [*Export an invite link for a chat*](method/messages.exportChatInvite)

---

##### messages checkChatInvite

:link: [*Check the validity of a chat invite link and get basic info about it*](method/messages.checkChatInvite)

---

##### messages importChatInvite

:link: [*Import a chat invite and join a private chat/supergroup/channel*](method/messages.importChatInvite)

---

##### messages getStickerSet

:link: [*Get info about a stickerset*](method/messages.getStickerSet)

---

##### messages installStickerSet

:link: [*Install a stickerset*](method/messages.installStickerSet)

---

##### messages uninstallStickerSet

:link: [*Uninstall a stickerset*](method/messages.uninstallStickerSet)

---

##### messages startBot

:link: [*Start a conversation with a bot using a deep linking parameter*](method/messages.startBot)

---

##### messages getMessagesViews

:link: [*Get and increase the view counter of a message sent or forwarded from a channel*](method/messages.getMessagesViews)

---

##### messages editChatAdmin

:link: [*Make a user admin in a basic group*](method/messages.editChatAdmin)

---

##### messages migrateChat

:link: [*Turn a basic group into a supergroup*](method/messages.migrateChat)

---

##### messages searchGlobal

:link: [*Search for messages and peers globally*](method/messages.searchGlobal)

---

##### messages reorderStickerSets

:link: [*Reorder installed stickersets*](method/messages.reorderStickerSets)

---

##### messages getDocumentByHash

:link: [*Get a document by its SHA256 hash, mainly used for gifs*](method/messages.getDocumentByHash)

---

##### messages getSavedGifs

:link: [*Get saved GIFs*](method/messages.getSavedGifs)

---

##### messages saveGif

:link: [*Add GIF to saved gifs list*](method/messages.saveGif)

---

##### messages getInlineBotResults

:link: [*Query an inline bot*](method/messages.getInlineBotResults)

---

##### messages setInlineBotResults

:link: [*Answer an inline query, for bots only*](method/messages.setInlineBotResults)

---

##### messages sendInlineBotResult

:link: [*Send a result obtained using messages\.getInlineBotResults*](method/messages.sendInlineBotResult)

---

##### messages getMessageEditData

:link: [*Find out if a media message&#039;s caption can be edited*](method/messages.getMessageEditData)

---

##### messages editMessage

:link: [*Edit message*](method/messages.editMessage)

---

##### messages editInlineBotMessage

:link: [*Edit an inline bot message*](method/messages.editInlineBotMessage)

---

##### messages getBotCallbackAnswer

:link: [*Press an inline callback button and get a callback answer from the bot*](method/messages.getBotCallbackAnswer)

---

##### messages setBotCallbackAnswer

:link: [*Set the callback answer to a user button press \(bots only\)*](method/messages.setBotCallbackAnswer)

---

##### messages getPeerDialogs

:link: [*Get dialog info of specified peers*](method/messages.getPeerDialogs)

---

##### messages saveDraft

:link: [*Save a message draft associated to a chat*](method/messages.saveDraft)

---

##### messages getAllDrafts

:link: [*Return all message drafts\.
Returns all the latest updateDraftMessage updates related to all chats with drafts*](method/messages.getAllDrafts)

---

##### messages getFeaturedStickers

:link: [*Get featured stickers*](method/messages.getFeaturedStickers)

---

##### messages readFeaturedStickers

:link: [*Mark new featured stickers as read*](method/messages.readFeaturedStickers)

---

##### messages getRecentStickers

:link: [*Get recent stickers*](method/messages.getRecentStickers)

---

##### messages saveRecentSticker

:link: [*Add/remove sticker from recent stickers list*](method/messages.saveRecentSticker)

---

##### messages clearRecentStickers

:link: [*Clear recent stickers*](method/messages.clearRecentStickers)

---

##### messages getArchivedStickers

:link: [*Get all archived stickers*](method/messages.getArchivedStickers)

---

##### messages getMaskStickers

:link: [*Get installed mask stickers*](method/messages.getMaskStickers)

---

##### messages getAttachedStickers

:link: [*Get stickers attached to a photo or video*](method/messages.getAttachedStickers)

---

##### messages setGameScore

:link: [*Use this method to set the score of the specified user in a game sent as a normal message \(bots only\)*](method/messages.setGameScore)

---

##### messages setInlineGameScore

:link: [*Use this method to set the score of the specified user in a game sent as an inline message \(bots only\)*](method/messages.setInlineGameScore)

---

##### messages getGameHighScores

:link: [*Get highscores of a game*](method/messages.getGameHighScores)

---

##### messages getInlineGameHighScores

:link: [*Get highscores of a game sent using an inline bot*](method/messages.getInlineGameHighScores)

---

##### messages getCommonChats

:link: [*Get chats in common with a user*](method/messages.getCommonChats)

---

##### messages getWebPage

:link: [*Get instant view page*](method/messages.getWebPage)

---

##### messages toggleDialogPin

:link: [*Pin/unpin a dialog*](method/messages.toggleDialogPin)

---

##### messages reorderPinnedDialogs

:link: [*Reorder pinned dialogs*](method/messages.reorderPinnedDialogs)

---

##### messages getPinnedDialogs

:link: [*Get pinned dialogs*](method/messages.getPinnedDialogs)

---

##### messages setBotShippingResults

:link: [*If you sent an invoice requesting a shipping address and the parameter is\_flexible was specified, the bot will receive an updateBotShippingQuery update\. Use this method to reply to shipping queries*](method/messages.setBotShippingResults)

---

##### messages setBotPrecheckoutResults

:link: [*Once the user has confirmed their payment and shipping details, the bot receives an updateBotPrecheckoutQuery update\.
Use this method to respond to such pre\-checkout queries\.
Note: Telegram must receive an answer within 10 seconds after the pre\-checkout query was sent*](method/messages.setBotPrecheckoutResults)

---

##### messages uploadMedia

:link: [*Upload a file and associate it to a chat \(without actually sending it to the chat\)*](method/messages.uploadMedia)

---

##### messages sendScreenshotNotification

:link: [*Notify the other user in a private chat that a screenshot of the chat was taken*](method/messages.sendScreenshotNotification)

---

##### messages getFavedStickers

:link: [*Get faved stickers*](method/messages.getFavedStickers)

---

##### messages faveSticker

:link: [*Mark or unmark a sticker as favorite*](method/messages.faveSticker)

---

##### messages getUnreadMentions

:link: [*Get unread messages where we were mentioned*](method/messages.getUnreadMentions)

---

##### messages readMentions

:link: [*Mark mentions as read; can be used in forums but cannot be used in monoforums*](method/messages.readMentions)

---

##### messages getRecentLocations

:link: [*Get all recent live locations sent to a specific chat: returns up to 1 location message \(messageMediaGeoLive\) per chat participant*](method/messages.getRecentLocations)

---

##### messages sendMultiMedia

:link: [*Send an album or grouped media*](method/messages.sendMultiMedia)

---

##### messages uploadEncryptedFile

:link: [*Upload encrypted file and associate it to a secret chat \(without actually sending it to the chat\)*](method/messages.uploadEncryptedFile)

---

##### messages searchStickerSets

:link: [*Search for stickersets*](method/messages.searchStickerSets)

---

##### messages getSplitRanges

:link: [*Get message ranges for saving the user&#039;s chat history*](method/messages.getSplitRanges)

---

##### messages markDialogUnread

:link: [*Manually mark dialog as unread*](method/messages.markDialogUnread)

---

##### messages getDialogUnreadMarks

:link: [*Get dialogs manually marked as unread*](method/messages.getDialogUnreadMarks)

---

##### messages clearAllDrafts

:link: [*Clear all drafts*](method/messages.clearAllDrafts)

---

##### messages updatePinnedMessage

:link: [*Pin a message*](method/messages.updatePinnedMessage)

---

##### messages sendVote

:link: [*Vote in a poll*](method/messages.sendVote)

---

##### messages getPollResults

:link: [*Get poll results*](method/messages.getPollResults)

---

##### messages getOnlines

:link: [*Get count of online users in a chat*](method/messages.getOnlines)

---

##### messages editChatAbout

:link: [*Edit the description of a group/supergroup/channel*](method/messages.editChatAbout)

---

##### messages editChatDefaultBannedRights

:link: [*Edit the default banned rights of a channel/supergroup/group*](method/messages.editChatDefaultBannedRights)

---

##### messages getEmojiKeywords

:link: [*Get localized emoji keywords &raquo;*](method/messages.getEmojiKeywords)

---

##### messages getEmojiKeywordsDifference

:link: [*Get changed emoji keywords &raquo;*](method/messages.getEmojiKeywordsDifference)

---

##### messages getEmojiKeywordsLanguages

:link: [*Obtain a list of related languages that must be used when fetching emoji keyword lists &raquo;*](method/messages.getEmojiKeywordsLanguages)

---

##### messages getEmojiURL

:link: [*Returns an HTTP URL which can be used to automatically log in into translation platform and suggest new emoji keywords &raquo;\. The URL will be valid for 30 seconds after generation*](method/messages.getEmojiURL)

---

##### messages getSearchCounters

:link: [*Get the number of results that would be found by a messages\.search call with the same parameters*](method/messages.getSearchCounters)

---

##### messages requestUrlAuth

:link: [*Get more info about a Seamless Telegram Login authorization request, for more info click here &raquo;*](method/messages.requestUrlAuth)

---

##### messages acceptUrlAuth

:link: [*Use this to accept a Seamless Telegram Login authorization request, for more info click here &raquo;*](method/messages.acceptUrlAuth)

---

##### messages hidePeerSettingsBar

:link: [*Should be called after the user hides the report spam/add as contact bar of a new chat, effectively prevents the user from executing the actions specified in the action bar &raquo;*](method/messages.hidePeerSettingsBar)

---

##### messages getScheduledHistory

:link: [*Get scheduled messages*](method/messages.getScheduledHistory)

---

##### messages getScheduledMessages

:link: [*Get scheduled messages*](method/messages.getScheduledMessages)

---

##### messages sendScheduledMessages

:link: [*Send scheduled messages right away*](method/messages.sendScheduledMessages)

---

##### messages deleteScheduledMessages

:link: [*Delete scheduled messages*](method/messages.deleteScheduledMessages)

---

##### messages getPollVotes

:link: [*Get poll results for non\-anonymous polls*](method/messages.getPollVotes)

---

##### messages toggleStickerSets

:link: [*Apply changes to multiple stickersets*](method/messages.toggleStickerSets)

---

##### messages getDialogFilters

:link: [*Get folders*](method/messages.getDialogFilters)

---

##### messages getSuggestedDialogFilters

:link: [*Get suggested folders*](method/messages.getSuggestedDialogFilters)

---

##### messages updateDialogFilter

:link: [*Update folder*](method/messages.updateDialogFilter)

---

##### messages updateDialogFiltersOrder

:link: [*Reorder folders*](method/messages.updateDialogFiltersOrder)

---

##### messages getOldFeaturedStickers

:link: [*Method for fetching previously featured stickers*](method/messages.getOldFeaturedStickers)

---

##### messages getReplies

:link: [*Get messages in a reply thread*](method/messages.getReplies)

---

##### messages getDiscussionMessage

:link: [*Get discussion message from the associated discussion group of a channel to show it on top of the comment section, without actually joining the group*](method/messages.getDiscussionMessage)

---

##### messages readDiscussion

:link: [*Mark a thread as read*](method/messages.readDiscussion)

---

##### messages unpinAllMessages

:link: [*Unpin all pinned messages*](method/messages.unpinAllMessages)

---

##### messages deleteChat

:link: [*Delete a chat*](method/messages.deleteChat)

---

##### messages deletePhoneCallHistory

:link: [*Delete the entire phone call history*](method/messages.deletePhoneCallHistory)

---

##### messages checkHistoryImport

:link: [*Obtains information about a chat export file, generated by a foreign chat app, click here for more info about imported chats &raquo;*](method/messages.checkHistoryImport)

---

##### messages initHistoryImport

:link: [*Import chat history from a foreign chat app into a specific Telegram chat, click here for more info about imported chats &raquo;*](method/messages.initHistoryImport)

---

##### messages uploadImportedMedia

:link: [*Upload a media file associated with an imported chat, click here for more info &raquo;*](method/messages.uploadImportedMedia)

---

##### messages startHistoryImport

:link: [*Complete the history import process, importing all messages into the chat\.
To be called only after initializing the import with messages\.initHistoryImport and uploading all files using messages\.uploadImportedMedia*](method/messages.startHistoryImport)

---

##### messages getExportedChatInvites

:link: [*Get info about the chat invites of a specific chat*](method/messages.getExportedChatInvites)

---

##### messages getExportedChatInvite

:link: [*Get info about a chat invite*](method/messages.getExportedChatInvite)

---

##### messages editExportedChatInvite

:link: [*Edit an exported chat invite*](method/messages.editExportedChatInvite)

---

##### messages deleteRevokedExportedChatInvites

:link: [*Delete all revoked chat invites*](method/messages.deleteRevokedExportedChatInvites)

---

##### messages deleteExportedChatInvite

:link: [*Delete a chat invite*](method/messages.deleteExportedChatInvite)

---

##### messages getAdminsWithInvites

:link: [*Get info about chat invites generated by admins*](method/messages.getAdminsWithInvites)

---

##### messages getChatInviteImporters

:link: [*Get info about the users that joined the chat using a specific chat invite*](method/messages.getChatInviteImporters)

---

##### messages setHistoryTTL

:link: [*Set maximum Time\-To\-Live of all messages in the specified chat*](method/messages.setHistoryTTL)

---

##### messages checkHistoryImportPeer

:link: [*Check whether chat history exported from another chat app can be imported into a specific Telegram chat, click here for more info &raquo;*](method/messages.checkHistoryImportPeer)

---

##### messages setChatTheme

:link: [*Change the chat theme of a certain chat, see here &raquo; for more info*](method/messages.setChatTheme)

---

##### messages getMessageReadParticipants

:link: [*Get which users read a specific message: only available for groups and supergroups with less than chat\_read\_mark\_size\_threshold members, read receipts will be stored for chat\_read\_mark\_expire\_period seconds after the message was sent, see client configuration for more info &raquo;*](method/messages.getMessageReadParticipants)

---

##### messages getSearchResultsCalendar

:link: [*Returns information about the next messages of the specified type in the chat split by days*](method/messages.getSearchResultsCalendar)

---

##### messages getSearchResultsPositions

:link: [*Returns sparse positions of messages of the specified type in the chat to be used for shared media scroll implementation*](method/messages.getSearchResultsPositions)

---

##### messages hideChatJoinRequest

:link: [*Dismiss or approve a chat join request related to a specific chat or channel*](method/messages.hideChatJoinRequest)

---

##### messages hideAllChatJoinRequests

:link: [*Dismiss or approve all join requests related to a specific chat or channel*](method/messages.hideAllChatJoinRequests)

---

##### messages toggleNoForwards

:link: [*Enable or disable content protection on a channel, group or private chat*](method/messages.toggleNoForwards)

---

##### messages saveDefaultSendAs

:link: [*Change the default peer that should be used when sending messages, reactions, poll votes to a specific group*](method/messages.saveDefaultSendAs)

---

##### messages sendReaction

:link: [*React to message*](method/messages.sendReaction)

---

##### messages getMessagesReactions

:link: [*Get message reactions &raquo;*](method/messages.getMessagesReactions)

---

##### messages getMessageReactionsList

:link: [*Get message reaction list, along with the sender of each reaction*](method/messages.getMessageReactionsList)

---

##### messages setChatAvailableReactions

:link: [*Change the set of message reactions &raquo; that can be used in a certain group, supergroup or channel*](method/messages.setChatAvailableReactions)

---

##### messages getAvailableReactions

:link: [*Obtain available message reactions &raquo;*](method/messages.getAvailableReactions)

---

##### messages setDefaultReaction

:link: [*Change default emoji reaction to use in the quick reaction menu: the value is synced across devices and can be fetched using help\.getConfig, reactions\_default field*](method/messages.setDefaultReaction)

---

##### messages translateText

:link: [*Translate a given text*](method/messages.translateText)

---

##### messages getUnreadReactions

:link: [*Get unread reactions to messages you sent*](method/messages.getUnreadReactions)

---

##### messages readReactions

:link: [*Mark message reactions &raquo; as read*](method/messages.readReactions)

---

##### messages searchSentMedia

:link: [*View and search recently sent media\.
This method does not support pagination*](method/messages.searchSentMedia)

---

##### messages getAttachMenuBots

:link: [*Returns installed attachment menu bot mini apps &raquo;*](method/messages.getAttachMenuBots)

---

##### messages getAttachMenuBot

:link: [*Returns attachment menu entry for a bot mini app that can be launched from the attachment menu &raquo;*](method/messages.getAttachMenuBot)

---

##### messages toggleBotInAttachMenu

:link: [*Enable or disable web bot attachment menu &raquo;*](method/messages.toggleBotInAttachMenu)

---

##### messages requestWebView

:link: [*Open a bot mini app, sending over user information after user confirmation*](method/messages.requestWebView)

---

##### messages prolongWebView

:link: [*Indicate to the server \(from the user side\) that the user is still using a web app*](method/messages.prolongWebView)

---

##### messages requestSimpleWebView

:link: [*Open a bot mini app*](method/messages.requestSimpleWebView)

---

##### messages sendWebViewResultMessage

:link: [*Terminate webview interaction started with messages\.requestWebView, sending the specified message to the chat on behalf of the user*](method/messages.sendWebViewResultMessage)

---

##### messages sendWebViewData

:link: [*Used by the user to relay data from an opened reply keyboard bot mini app to the bot that owns it*](method/messages.sendWebViewData)

---

##### messages transcribeAudio

:link: [*Transcribe voice message*](method/messages.transcribeAudio)

---

##### messages rateTranscribedAudio

:link: [*Rate transcribed voice message*](method/messages.rateTranscribedAudio)

---

##### messages getCustomEmojiDocuments

:link: [*Fetch custom emoji stickers &raquo;*](method/messages.getCustomEmojiDocuments)

---

##### messages getEmojiStickers

:link: [*Gets the list of currently installed custom emoji stickersets*](method/messages.getEmojiStickers)

---

##### messages getFeaturedEmojiStickers

:link: [*Gets featured custom emoji stickersets*](method/messages.getFeaturedEmojiStickers)

---

##### messages reportReaction

:link: [*Report a message reaction*](method/messages.reportReaction)

---

##### messages getTopReactions

:link: [*Got popular message reactions*](method/messages.getTopReactions)

---

##### messages getRecentReactions

:link: [*Get recently used message reactions*](method/messages.getRecentReactions)

---

##### messages clearRecentReactions

:link: [*Clear recently used message reactions*](method/messages.clearRecentReactions)

---

##### messages getExtendedMedia

:link: [*Fetch updated information about paid media, see here &raquo; for the full flow*](method/messages.getExtendedMedia)

---

##### messages setDefaultHistoryTTL

:link: [*Changes the default value of the Time\-To\-Live setting, applied to all new chats*](method/messages.setDefaultHistoryTTL)

---

##### messages getDefaultHistoryTTL

:link: [*Gets the default value of the Time\-To\-Live setting, applied to all new chats*](method/messages.getDefaultHistoryTTL)

---

##### messages sendBotRequestedPeer

:link: [*Send one or more chosen peers, as requested by a keyboardButtonRequestPeer button*](method/messages.sendBotRequestedPeer)

---

##### messages getEmojiGroups

:link: [*Represents a list of emoji categories*](method/messages.getEmojiGroups)

---

##### messages getEmojiStatusGroups

:link: [*Represents a list of emoji categories, to be used when selecting custom emojis to set as custom emoji status*](method/messages.getEmojiStatusGroups)

---

##### messages getEmojiProfilePhotoGroups

:link: [*Represents a list of emoji categories, to be used when selecting custom emojis to set as profile picture*](method/messages.getEmojiProfilePhotoGroups)

---

##### messages searchCustomEmoji

:link: [*Look for custom emojis associated to a UTF8 emoji*](method/messages.searchCustomEmoji)

---

##### messages togglePeerTranslations

:link: [*Show or hide the real\-time chat translation popup for a certain chat*](method/messages.togglePeerTranslations)

---

##### messages getBotApp

:link: [*Obtain information about a direct link Mini App*](method/messages.getBotApp)

---

##### messages requestAppWebView

:link: [*Open a bot mini app from a direct Mini App deep link, sending over user information after user confirmation*](method/messages.requestAppWebView)

---

##### messages setChatWallPaper

:link: [*Set a custom wallpaper &raquo; in a specific private chat with another user*](method/messages.setChatWallPaper)

---

##### messages searchEmojiStickerSets

:link: [*Search for custom emoji stickersets &raquo;*](method/messages.searchEmojiStickerSets)

---

##### messages getSavedDialogs

:link: [*Returns the current saved dialog list &raquo; or monoforum topic list &raquo;*](method/messages.getSavedDialogs)

---

##### messages getSavedHistory

:link: [*Fetch saved messages &raquo; forwarded from a specific peer, or fetch messages from a monoforum topic &raquo;*](method/messages.getSavedHistory)

---

##### messages deleteSavedHistory

:link: [*Deletes messages from a monoforum topic &raquo;, or deletes messages forwarded from a specific peer to saved messages &raquo;*](method/messages.deleteSavedHistory)

---

##### messages getPinnedSavedDialogs

:link: [*Get pinned saved dialogs, see here &raquo; for more info*](method/messages.getPinnedSavedDialogs)

---

##### messages toggleSavedDialogPin

:link: [*Pin or unpin a saved message dialog &raquo;*](method/messages.toggleSavedDialogPin)

---

##### messages reorderPinnedSavedDialogs

:link: [*Reorder pinned saved message dialogs &raquo;*](method/messages.reorderPinnedSavedDialogs)

---

##### messages getSavedReactionTags

:link: [*Fetch the full list of saved message tags created by the user*](method/messages.getSavedReactionTags)

---

##### messages updateSavedReactionTag

:link: [*Update the description of a saved message tag &raquo;*](method/messages.updateSavedReactionTag)

---

##### messages getDefaultTagReactions

:link: [*Fetch a default recommended list of saved message tag reactions*](method/messages.getDefaultTagReactions)

---

##### messages getOutboxReadDate

:link: [*Get the exact read date of one of our messages, sent to a private chat with another user*](method/messages.getOutboxReadDate)

---

##### messages getQuickReplies

:link: [*Fetch basic info about all existing quick reply shortcuts*](method/messages.getQuickReplies)

---

##### messages reorderQuickReplies

:link: [*Reorder quick reply shortcuts*](method/messages.reorderQuickReplies)

---

##### messages checkQuickReplyShortcut

:link: [*Before offering the user the choice to add a message to a quick reply shortcut, to make sure that none of the limits specified here &raquo; were reached*](method/messages.checkQuickReplyShortcut)

---

##### messages editQuickReplyShortcut

:link: [*Rename a quick reply shortcut\.
This will emit an updateQuickReplies update to other logged\-in sessions*](method/messages.editQuickReplyShortcut)

---

##### messages deleteQuickReplyShortcut

:link: [*Completely delete a quick reply shortcut\.
This will also emit an updateDeleteQuickReply update to other logged\-in sessions \(and no updateDeleteQuickReplyMessages updates, even if all the messages in the shortcuts are also deleted by this method\)*](method/messages.deleteQuickReplyShortcut)

---

##### messages getQuickReplyMessages

:link: [*Fetch \(a subset or all\) messages in a quick reply shortcut &raquo;*](method/messages.getQuickReplyMessages)

---

##### messages sendQuickReplyMessages

:link: [*Send a quick reply shortcut &raquo;*](method/messages.sendQuickReplyMessages)

---

##### messages deleteQuickReplyMessages

:link: [*Delete one or more messages from a quick reply shortcut\. This will also emit an updateDeleteQuickReplyMessages update*](method/messages.deleteQuickReplyMessages)

---

##### messages toggleDialogFilterTags

:link: [*Enable or disable folder tags &raquo;*](method/messages.toggleDialogFilterTags)

---

##### messages getMyStickers

:link: [*Fetch all stickersets &raquo; owned by the current user*](method/messages.getMyStickers)

---

##### messages getEmojiStickerGroups

:link: [*Represents a list of emoji categories, to be used when choosing a sticker*](method/messages.getEmojiStickerGroups)

---

##### messages getAvailableEffects

:link: [*Fetch the full list of usable animated message effects &raquo;*](method/messages.getAvailableEffects)

---

##### messages editFactCheck

:link: [*Edit/create a fact\-check on a message*](method/messages.editFactCheck)

---

##### messages deleteFactCheck

:link: [*Delete a fact\-check from a message*](method/messages.deleteFactCheck)

---

##### messages getFactCheck

:link: [*Fetch one or more factchecks, see here &raquo; for the full flow*](method/messages.getFactCheck)

---

##### messages requestMainWebView

:link: [*Open a Main Mini App*](method/messages.requestMainWebView)

---

##### messages sendPaidReaction

:link: [*Sends one or more paid Telegram Star reactions &raquo;, transferring Telegram Stars &raquo; to a channel&#039;s balance*](method/messages.sendPaidReaction)

---

##### messages togglePaidReactionPrivacy

:link: [*Changes the privacy of already sent paid reactions on a specific message*](method/messages.togglePaidReactionPrivacy)

---

##### messages getPaidReactionPrivacy

:link: [*Fetches an updatePaidReactionPrivacy update with the current default paid reaction privacy, see here &raquo; for more info*](method/messages.getPaidReactionPrivacy)

---

##### messages viewSponsoredMessage

:link: [*Mark a specific sponsored message &raquo; as read*](method/messages.viewSponsoredMessage)

---

##### messages clickSponsoredMessage

:link: [*Informs the server that the user has interacted with a sponsored message in one of the ways listed here &raquo;*](method/messages.clickSponsoredMessage)

---

##### messages reportSponsoredMessage

:link: [*Report a sponsored message &raquo;, see here &raquo; for more info on the full flow*](method/messages.reportSponsoredMessage)

---

##### messages getSponsoredMessages

:link: [*Get a list of sponsored messages for a peer, see here &raquo; for more info*](method/messages.getSponsoredMessages)

---

##### messages savePreparedInlineMessage

:link: [*Save a prepared inline message, to be shared by the user of the mini app using a web\_app\_send\_prepared\_message event*](method/messages.savePreparedInlineMessage)

---

##### messages getPreparedInlineMessage

:link: [*Obtain a prepared inline message generated by a mini app: invoked when handling web\_app\_send\_prepared\_message events*](method/messages.getPreparedInlineMessage)

---

##### messages searchStickers

:link: [*Search for stickers using AI\-powered keyword search*](method/messages.searchStickers)

---

##### messages reportMessagesDelivery

:link: [*Used for Telegram Gateway verification messages &raquo;: indicate to the server that one or more messages were received by the client, if requested by the message\.report\_delivery\_until\_date flag or the equivalent flag in push notifications*](method/messages.reportMessagesDelivery)

---

##### messages getSavedDialogsByID

:link: [*Obtain information about specific saved message dialogs &raquo; or monoforum topics &raquo;*](method/messages.getSavedDialogsByID)

---

##### messages readSavedHistory

:link: [*Mark messages as read in a monoforum topic &raquo;*](method/messages.readSavedHistory)

---

##### messages toggleTodoCompleted

:link: [*Mark one or more items of a todo list &raquo; as completed or not completed*](method/messages.toggleTodoCompleted)

---

##### messages appendTodoList

:link: [*Appends one or more items to a todo list &raquo;*](method/messages.appendTodoList)

---

##### messages toggleSuggestedPostApproval

:link: [*Approve or reject a suggested post &raquo;*](method/messages.toggleSuggestedPostApproval)

---

##### messages getForumTopics

:link: [*Get topics of a forum*](method/messages.getForumTopics)

---

##### messages getForumTopicsByID

:link: [*Get forum topics by their ID*](method/messages.getForumTopicsByID)

---

##### messages editForumTopic

:link: [*Edit forum topic*](method/messages.editForumTopic)

---

##### messages updatePinnedForumTopic

:link: [*Pin or unpin forum topics*](method/messages.updatePinnedForumTopic)

---

##### messages reorderPinnedForumTopics

:link: [*Reorder pinned forum topics*](method/messages.reorderPinnedForumTopics)

---

##### messages createForumTopic

:link: [*Create a forum topic*](method/messages.createForumTopic)

---

##### messages deleteTopicHistory

:link: [*Delete message history of a forum topic*](method/messages.deleteTopicHistory)

---

##### messages getEmojiGameInfo

:link: [*Fetch dice game information*](method/messages.getEmojiGameInfo)

---

##### messages summarizeText

:link: [*Summarize the contents of a message with AI, see here &raquo; for more info*](method/messages.summarizeText)

---

##### messages editChatCreator

:link: [*Transfer the ownership of a basic group, supergroup or channel to another user, see here &raquo; for the full flow*](method/messages.editChatCreator)

---

##### messages getFutureChatCreatorAfterLeave

:link: [*Group/channel owners only: returns the ID of the user that will become the new owner of the group if we decide to leave the group, see here &raquo; for more info on the full flow*](method/messages.getFutureChatCreatorAfterLeave)

---

##### messages editChatParticipantRank

:link: [*Edit a group participant&#039;s tag &raquo;*](method/messages.editChatParticipantRank)

---

##### messages declineUrlAuth

:link: [*Decline an incoming OAuth authorization request &raquo;, notifying the server that the user refused the login request*](method/messages.declineUrlAuth)

---

##### messages checkUrlAuthMatchCode

:link: [*Validate the match code selected by the user against the code shown on the login page, as part of the OAuth authorization flow &raquo;*](method/messages.checkUrlAuthMatchCode)

---

##### messages composeMessageWithAI

:link: [*Invokes telegram&#039;s AI Editor that can translate, transform, fixup and/or emojify your message in a number of different ways, privately powered by Cocoon, see here &raquo; for more info\!*](method/messages.composeMessageWithAI)

---

##### messages reportReadMetrics

:link: [*Report viewport read metrics for visible messages, indicating how long each message stayed in the chat viewport, see here &raquo; for more info on the full flow*](method/messages.reportReadMetrics)

---

##### messages reportMusicListen

:link: [*Report the listening duration of a music track \(audio document without the voice flag\), see here &raquo; for more info on the full flow*](method/messages.reportMusicListen)

---

##### messages addPollAnswer

:link: [*Add an answer option to an open\-answer poll &raquo;*](method/messages.addPollAnswer)

---

##### messages deletePollAnswer

:link: [*Remove an answer option from an open\-answer poll &raquo;*](method/messages.deletePollAnswer)

---

##### messages getUnreadPollVotes

:link: [*Get messages containing polls with unread votes &raquo;*](method/messages.getUnreadPollVotes)

---

##### messages readPollVotes

:link: [*Mark all unread poll votes &raquo; in a chat as read*](method/messages.readPollVotes)

---

##### messages setBotGuestChatResult

:link: [*Bots may use this method to answer a guest mode &raquo; query received via an updateBotGuestChatQuery update, providing the message to post into the chat as a guest, see here &raquo; for more info*](method/messages.setBotGuestChatResult)

---

##### messages deleteParticipantReactions

:link: [*As an admin, remove all of a specific participant&#039;s reactions from every message in a group or channel*](method/messages.deleteParticipantReactions)

---

##### messages deleteParticipantReaction

:link: [*As an admin, remove all of a specific participant&#039;s reactions from a single message*](method/messages.deleteParticipantReaction)

---

##### messages getPersonalChannelHistory

:link: [*Fetch the message history of a user&#039;s personal channel &raquo;*](method/messages.getPersonalChannelHistory)

---

##### messages getRichMessage

:link: [*NOTHING*](method/messages.getRichMessage)

---

##### messages translateRichMessage

:link: [*NOTHING*](method/messages.translateRichMessage)

---

##### messages composeRichMessageWithAI

:link: [*NOTHING*](method/messages.composeRichMessageWithAI)

---

##### messages requestChatJoinWebView

:link: [*NOTHING*](method/messages.requestChatJoinWebView)

---

##### messages setShareTheme

:link: [*NOTHING*](method/messages.setShareTheme)

---

##### messages getShareThemeBackdrops

:link: [*NOTHING*](method/messages.getShareThemeBackdrops)

---

##### messages getBotWidgetQueryAnswer

:link: [*NOTHING*](method/messages.getBotWidgetQueryAnswer)

---

##### messages setBotWidgetQueryAnswer

:link: [*NOTHING*](method/messages.setBotWidgetQueryAnswer)

---

##### messages editMessageWidgetData

:link: [*NOTHING*](method/messages.editMessageWidgetData)

---

##### messages editInlineBotMessageWidgetData

:link: [*NOTHING*](method/messages.editInlineBotMessageWidgetData)

---

##### messages editWidgetData

:link: [*NOTHING*](method/messages.editWidgetData)

---

##### messages getWidgetPublicData

:link: [*NOTHING*](method/messages.getWidgetPublicData)

---

##### messages transcribeAudioFile

:link: [*NOTHING*](method/messages.transcribeAudioFile)

---

##### messages getTranscriptionLangs

:link: [*NOTHING*](method/messages.getTranscriptionLangs)

---

##### messages inviteUsersToBot

:link: [*NOTHING*](method/messages.inviteUsersToBot)

---

##### messages getTranscriptionModels

:link: [*NOTHING*](method/messages.getTranscriptionModels)

---

##### messages reportFeedEvents

:link: [*NOTHING*](method/messages.reportFeedEvents)

---

##### messages reportNotSpam

:link: [*NOTHING*](method/messages.reportNotSpam)

---

##### messages getVoipModels

:link: [*NOTHING*](method/messages.getVoipModels)

---

##### updates getState

:link: [*Returns a current state of updates*](method/updates.getState)

---

##### updates getDifference

:link: [*Get new updates*](method/updates.getDifference)

---

##### updates getChannelDifference

:link: [*Returns the difference between the current state of updates of a certain channel and transmitted*](method/updates.getChannelDifference)

---

##### photos updateProfilePhoto

:link: [*Installs a previously uploaded photo as a profile photo*](method/photos.updateProfilePhoto)

---

##### photos uploadProfilePhoto

:link: [*Updates current user profile photo*](method/photos.uploadProfilePhoto)

---

##### photos deletePhotos

:link: [*Deletes profile photos\. The method returns a list of successfully deleted photo IDs*](method/photos.deletePhotos)

---

##### photos getUserPhotos

:link: [*Returns the list of user photos*](method/photos.getUserPhotos)

---

##### photos uploadContactProfilePhoto

:link: [*Upload a custom profile picture for a contact, or suggest a new profile picture to a contact*](method/photos.uploadContactProfilePhoto)

---

##### upload saveFilePart

:link: [*Saves a part of file for further sending to one of the methods*](method/upload.saveFilePart)

---

##### upload getFile

:link: [*Returns content of a whole file or its part*](method/upload.getFile)

---

##### upload saveBigFilePart

:link: [*Saves a part of a large file \(over 10 MB in size\) to be later passed to one of the methods*](method/upload.saveBigFilePart)

---

##### upload getWebFile

:link: [*Returns content of a web file, by proxying the request through telegram, see the webfile docs for more info*](method/upload.getWebFile)

---

##### upload getCdnFile

:link: [*Download a CDN file*](method/upload.getCdnFile)

---

##### upload reuploadCdnFile

:link: [*Request a reupload of a certain file to a CDN DC*](method/upload.reuploadCdnFile)

---

##### upload getCdnFileHashes

:link: [*Get SHA256 hashes for verifying downloaded CDN files*](method/upload.getCdnFileHashes)

---

##### upload getFileHashes

:link: [*Get SHA256 hashes for verifying downloaded files*](method/upload.getFileHashes)

---

##### help getConfig

:link: [*Returns current configuration, including data center configuration*](method/help.getConfig)

---

##### help getNearestDc

:link: [*Returns info on data center nearest to the user*](method/help.getNearestDc)

---

##### help getAppUpdate

:link: [*Returns information on update availability for the current application*](method/help.getAppUpdate)

---

##### help getInviteText

:link: [*Returns localized text of a text message with an invitation*](method/help.getInviteText)

---

##### help getSupport

:link: [*Returns the support user for the &quot;ask a question&quot; feature*](method/help.getSupport)

---

##### help setBotUpdatesStatus

:link: [*Informs the server about the number of pending bot updates if they haven&#039;t been processed for a long time; for bots only*](method/help.setBotUpdatesStatus)

---

##### help getCdnConfig

:link: [*Get configuration for CDN file downloads*](method/help.getCdnConfig)

---

##### help getRecentMeUrls

:link: [*Get recently used t\.me links*](method/help.getRecentMeUrls)

---

##### help getTermsOfServiceUpdate

:link: [*Look for updates of telegram&#039;s terms of service*](method/help.getTermsOfServiceUpdate)

---

##### help acceptTermsOfService

:link: [*Accept the new terms of service*](method/help.acceptTermsOfService)

---

##### help getDeepLinkInfo

:link: [*Get info about an unsupported deep link, see here for more info &raquo;*](method/help.getDeepLinkInfo)

---

##### help getAppConfig

:link: [*Get app\-specific configuration, see client configuration for more info on the result*](method/help.getAppConfig)

---

##### help saveAppLog

:link: [*Saves logs of application on the server*](method/help.saveAppLog)

---

##### help getPassportConfig

:link: [*Get passport configuration*](method/help.getPassportConfig)

---

##### help getSupportName

:link: [*Get localized name of the telegram support user*](method/help.getSupportName)

---

##### help getUserInfo

:link: [*Can only be used by TSF members to obtain internal information*](method/help.getUserInfo)

---

##### help editUserInfo

:link: [*Internal use*](method/help.editUserInfo)

---

##### help getPromoData

:link: [*Returns a set of useful suggestions and PSA/MTProxy sponsored peers, see here &raquo; for more info*](method/help.getPromoData)

---

##### help hidePromoData

:link: [*Hide MTProxy/Public Service Announcement information*](method/help.hidePromoData)

---

##### help dismissSuggestion

:link: [*Dismiss a suggestion, see here for more info &raquo;*](method/help.dismissSuggestion)

---

##### help getCountriesList

:link: [*Get name, ISO code, localized name and phone codes/patterns of all available countries*](method/help.getCountriesList)

---

##### help getPremiumPromo

:link: [*Get Telegram Premium promotion information*](method/help.getPremiumPromo)

---

##### help getPeerColors

:link: [*Get the set of accent color palettes &raquo; that can be used for message accents*](method/help.getPeerColors)

---

##### help getPeerProfileColors

:link: [*Get the set of accent color palettes &raquo; that can be used in profile page backgrounds*](method/help.getPeerProfileColors)

---

##### help getTimezonesList

:link: [*Returns timezone information that may be used elsewhere in the API, such as to set Telegram Business opening hours &raquo;*](method/help.getTimezonesList)

---

##### channels readHistory

:link: [*Mark channel/supergroup history as read*](method/channels.readHistory)

---

##### channels deleteMessages

:link: [*Delete messages in a channel/supergroup*](method/channels.deleteMessages)

---

##### channels reportSpam

:link: [*Reports some messages from a user in a supergroup as spam; requires administrator rights in the supergroup*](method/channels.reportSpam)

---

##### channels getMessages

:link: [*Get channel/supergroup messages*](method/channels.getMessages)

---

##### channels getParticipants

:link: [*Get the participants of a supergroup/channel*](method/channels.getParticipants)

---

##### channels getParticipant

:link: [*Get info about a channel/supergroup participant*](method/channels.getParticipant)

---

##### channels getChannels

:link: [*Get info about channels/supergroups*](method/channels.getChannels)

---

##### channels getFullChannel

:link: [*Get full info about a supergroup, gigagroup or channel*](method/channels.getFullChannel)

---

##### channels createChannel

:link: [*Create a supergroup/channel*](method/channels.createChannel)

---

##### channels editAdmin

:link: [*Modify the admin rights of a user in a supergroup/channel*](method/channels.editAdmin)

---

##### channels editTitle

:link: [*Edit the name of a channel/supergroup*](method/channels.editTitle)

---

##### channels editPhoto

:link: [*Change the photo of a channel/supergroup*](method/channels.editPhoto)

---

##### channels checkUsername

:link: [*Check if a username is free and can be assigned to a channel/supergroup*](method/channels.checkUsername)

---

##### channels updateUsername

:link: [*Change or remove the username of a supergroup/channel*](method/channels.updateUsername)

---

##### channels joinChannel

:link: [*Join a channel/supergroup*](method/channels.joinChannel)

---

##### channels leaveChannel

:link: [*Leave a channel/supergroup*](method/channels.leaveChannel)

---

##### channels inviteToChannel

:link: [*Invite users to a channel/supergroup*](method/channels.inviteToChannel)

---

##### channels deleteChannel

:link: [*Delete a channel/supergroup*](method/channels.deleteChannel)

---

##### channels exportMessageLink

:link: [*Get link and embed info of a message in a channel/supergroup*](method/channels.exportMessageLink)

---

##### channels toggleSignatures

:link: [*Enable/disable message signatures in channels*](method/channels.toggleSignatures)

---

##### channels getAdminedPublicChannels

:link: [*Get channels/supergroups/geogroups we&#039;re admin in\. Usually called when the user exceeds the limit for owned public channels/supergroups/geogroups, and the user is given the choice to remove one of his channels/supergroups/geogroups*](method/channels.getAdminedPublicChannels)

---

##### channels editBanned

:link: [*Ban/unban/kick a user in a supergroup/channel*](method/channels.editBanned)

---

##### channels getAdminLog

:link: [*Get the admin log of a channel/supergroup*](method/channels.getAdminLog)

---

##### channels setStickers

:link: [*Associate a stickerset to the supergroup*](method/channels.setStickers)

---

##### channels readMessageContents

:link: [*Mark channel/supergroup message contents as read, emitting an updateChannelReadMessagesContents*](method/channels.readMessageContents)

---

##### channels deleteHistory

:link: [*Delete the history of a supergroup*](method/channels.deleteHistory)

---

##### channels togglePreHistoryHidden

:link: [*Hide/unhide message history for new channel/supergroup users*](method/channels.togglePreHistoryHidden)

---

##### channels getLeftChannels

:link: [*Get a list of channels/supergroups we left, requires a takeout session, see here &raquo; for more info*](method/channels.getLeftChannels)

---

##### channels getGroupsForDiscussion

:link: [*Get all groups that can be used as discussion groups*](method/channels.getGroupsForDiscussion)

---

##### channels setDiscussionGroup

:link: [*Associate a group to a channel as discussion group for that channel*](method/channels.setDiscussionGroup)

---

##### channels editLocation

:link: [*Edit location of geogroup, see here &raquo; for more info on geogroups*](method/channels.editLocation)

---

##### channels toggleSlowMode

:link: [*Toggle supergroup slow mode: if enabled, users will only be able to send one message every seconds seconds*](method/channels.toggleSlowMode)

---

##### channels getInactiveChannels

:link: [*Get inactive channels and supergroups*](method/channels.getInactiveChannels)

---

##### channels convertToGigagroup

:link: [*Convert a supergroup to a gigagroup, when requested by channel suggestions*](method/channels.convertToGigagroup)

---

##### channels getSendAs

:link: [*Obtains a list of peers that can be displayed as the sender in a specific context\. With for\_live\_stories, returns peers that may author live story in\-call messages &raquo;*](method/channels.getSendAs)

---

##### channels deleteParticipantHistory

:link: [*Delete all messages sent by a specific participant of a given supergroup*](method/channels.deleteParticipantHistory)

---

##### channels toggleJoinToSend

:link: [*Set whether all users should join a discussion group in order to comment on a post &raquo;*](method/channels.toggleJoinToSend)

---

##### channels toggleJoinRequest

:link: [*Set whether all users should request admin approval to join the group &raquo;*](method/channels.toggleJoinRequest)

---

##### channels reorderUsernames

:link: [*Reorder active usernames*](method/channels.reorderUsernames)

---

##### channels toggleUsername

:link: [*Activate or deactivate a purchased fragment\.com username associated to a supergroup or channel we own*](method/channels.toggleUsername)

---

##### channels deactivateAllUsernames

:link: [*Disable all purchased usernames of a supergroup or channel*](method/channels.deactivateAllUsernames)

---

##### channels toggleForum

:link: [*Enable or disable forum functionality in a supergroup*](method/channels.toggleForum)

---

##### channels toggleAntiSpam

:link: [*Enable or disable the native antispam system*](method/channels.toggleAntiSpam)

---

##### channels reportAntiSpamFalsePositive

:link: [*Report a native antispam false positive*](method/channels.reportAntiSpamFalsePositive)

---

##### channels toggleParticipantsHidden

:link: [*Hide or display the participants list in a supergroup*](method/channels.toggleParticipantsHidden)

---

##### channels updateColor

:link: [*Update the accent color and background custom emoji &raquo; of a channel*](method/channels.updateColor)

---

##### channels toggleViewForumAsMessages

:link: [*Users may also choose to display messages from all topics of a forum as if they were sent to a normal group, using a &quot;View as messages&quot; setting in the local client: this setting only affects the current account, and is synced to other logged in sessions using this method*](method/channels.toggleViewForumAsMessages)

---

##### channels getChannelRecommendations

:link: [*Obtain a list of similarly themed public channels, selected based on similarities in their subscriber bases*](method/channels.getChannelRecommendations)

---

##### channels updateEmojiStatus

:link: [*Set an emoji status for a channel or supergroup*](method/channels.updateEmojiStatus)

---

##### channels setBoostsToUnblockRestrictions

:link: [*Admins with ban\_users admin rights &raquo; may allow users that apply a certain number of booosts &raquo; to the group to bypass slow mode &raquo; and other &raquo; supergroup restrictions, see here &raquo; for more info*](method/channels.setBoostsToUnblockRestrictions)

---

##### channels setEmojiStickers

:link: [*Set a custom emoji stickerset for supergroups\. Only usable after reaching at least the boost level &raquo; specified in the group\_emoji\_stickers\_level\_min &raquo; config parameter*](method/channels.setEmojiStickers)

---

##### channels restrictSponsoredMessages

:link: [*Disable ads on the specified channel, for all users*](method/channels.restrictSponsoredMessages)

---

##### channels searchPosts

:link: [*Globally search for posts from public channels &raquo; \(including those we aren&#039;t a member of\) containing either a specific hashtag, or a full text query*](method/channels.searchPosts)

---

##### channels updatePaidMessagesPrice

:link: [*Enable or disable paid messages &raquo; in this supergroup or monoforum*](method/channels.updatePaidMessagesPrice)

---

##### channels toggleAutotranslation

:link: [*Toggle autotranslation in a channel, for all users: see here &raquo; for more info*](method/channels.toggleAutotranslation)

---

##### channels getMessageAuthor

:link: [*Can only be invoked by non\-bot admins of a monoforum &raquo;, obtains the original sender of a message sent by other monoforum admins to the monoforum, on behalf of the channel associated to the monoforum*](method/channels.getMessageAuthor)

---

##### channels checkSearchPostsFlood

:link: [*Check if the specified global post search &raquo; requires payment*](method/channels.checkSearchPostsFlood)

---

##### channels setMainProfileTab

:link: [*Changes the main profile tab of a channel, see here &raquo; for more info*](method/channels.setMainProfileTab)

---

##### channels editChannelNews

:link: [*NOTHING*](method/channels.editChannelNews)

---

##### bots sendCustomRequest

:link: [*Sends a custom request; for bots only*](method/bots.sendCustomRequest)

---

##### bots answerWebhookJSONQuery

:link: [*Answers a custom query; for bots only*](method/bots.answerWebhookJSONQuery)

---

##### bots setBotCommands

:link: [*Set bot command list*](method/bots.setBotCommands)

---

##### bots resetBotCommands

:link: [*Clear bot commands for the specified bot scope and language code*](method/bots.resetBotCommands)

---

##### bots getBotCommands

:link: [*Obtain a list of bot commands for the specified bot scope and language code*](method/bots.getBotCommands)

---

##### bots setBotMenuButton

:link: [*Sets the menu button action &raquo; for a given user or for all users*](method/bots.setBotMenuButton)

---

##### bots getBotMenuButton

:link: [*Gets the menu button action for a given user or for all users, previously set using bots\.setBotMenuButton; users can see this information in the botInfo constructor*](method/bots.getBotMenuButton)

---

##### bots setBotBroadcastDefaultAdminRights

:link: [*Set the default suggested admin rights for bots being added as admins to channels, see here for more info on how to handle them &raquo;*](method/bots.setBotBroadcastDefaultAdminRights)

---

##### bots setBotGroupDefaultAdminRights

:link: [*Set the default suggested admin rights for bots being added as admins to groups, see here for more info on how to handle them &raquo;*](method/bots.setBotGroupDefaultAdminRights)

---

##### bots setBotInfo

:link: [*Set localized name, about text and description of a bot \(or of the current account, if called by a bot\)*](method/bots.setBotInfo)

---

##### bots getBotInfo

:link: [*Get localized name, about text and description of a bot \(or of the current account, if called by a bot\)*](method/bots.getBotInfo)

---

##### bots reorderUsernames

:link: [*Reorder usernames associated to a bot we own*](method/bots.reorderUsernames)

---

##### bots toggleUsername

:link: [*Activate or deactivate a purchased fragment\.com username associated to a bot we own*](method/bots.toggleUsername)

---

##### bots canSendMessage

:link: [*Check whether the specified bot can send us messages*](method/bots.canSendMessage)

---

##### bots allowSendMessage

:link: [*Allow the specified bot to send us messages*](method/bots.allowSendMessage)

---

##### bots invokeWebViewCustomMethod

:link: [*Send a custom request from a mini bot app, triggered by a web\_app\_invoke\_custom\_method event &raquo;*](method/bots.invokeWebViewCustomMethod)

---

##### bots getPopularAppBots

:link: [*Fetch popular Main Mini Apps, to be used in the apps tab of global search &raquo;*](method/bots.getPopularAppBots)

---

##### bots addPreviewMedia

:link: [*Add a main mini app preview, see here &raquo; for more info*](method/bots.addPreviewMedia)

---

##### bots editPreviewMedia

:link: [*Edit a main mini app preview, see here &raquo; for more info*](method/bots.editPreviewMedia)

---

##### bots deletePreviewMedia

:link: [*Delete a main mini app preview, see here &raquo; for more info*](method/bots.deletePreviewMedia)

---

##### bots reorderPreviewMedias

:link: [*Reorder a main mini app previews, see here &raquo; for more info*](method/bots.reorderPreviewMedias)

---

##### bots getPreviewInfo

:link: [*Bot owners only, fetch main mini app preview information, see here &raquo; for more info*](method/bots.getPreviewInfo)

---

##### bots getPreviewMedias

:link: [*Fetch main mini app previews, see here &raquo; for more info*](method/bots.getPreviewMedias)

---

##### bots updateUserEmojiStatus

:link: [*Change the emoji status of a user \(invoked by bots, see here &raquo; for more info on the full flow\)*](method/bots.updateUserEmojiStatus)

---

##### bots toggleUserEmojiStatusPermission

:link: [*Allow or prevent a bot from changing our emoji status &raquo;*](method/bots.toggleUserEmojiStatusPermission)

---

##### bots checkDownloadFileParams

:link: [*Check if a mini app can request the download of a specific file: called when handling web\_app\_request\_file\_download events &raquo;*](method/bots.checkDownloadFileParams)

---

##### bots getAdminedBots

:link: [*Get a list of bots owned by the current user*](method/bots.getAdminedBots)

---

##### bots updateStarRefProgram

:link: [*Create, edit or delete the affiliate program of a bot we own*](method/bots.updateStarRefProgram)

---

##### bots setCustomVerification

:link: [*Verify a user or chat on behalf of an organization &raquo;*](method/bots.setCustomVerification)

---

##### bots getBotRecommendations

:link: [*Obtain a list of similarly themed bots, selected based on similarities in their subscriber bases, see here &raquo; for more info*](method/bots.getBotRecommendations)

---

##### bots checkUsername

:link: [*Check whether a username is available and valid for use when creating a managed bot &raquo;*](method/bots.checkUsername)

---

##### bots createBot

:link: [*Create a managed bot &raquo; owned by the current user and controlled by the specified manager bot*](method/bots.createBot)

---

##### bots exportBotToken

:link: [*Export the bot token of a managed bot &raquo;; can only be called by the manager bot*](method/bots.exportBotToken)

---

##### bots requestWebViewButton

:link: [*Bots may use this method to prepare a peer request button for a Mini App, see here &raquo; for more info*](method/bots.requestWebViewButton)

---

##### bots getRequestedWebViewButton

:link: [*Fetch the peer request button a bot prepared for a Mini App with bots\.requestWebViewButton, invoked when the Mini App emits a web\_app\_request\_chat event, see here &raquo; for more info*](method/bots.getRequestedWebViewButton)

---

##### bots getAccessSettings

:link: [*Get the access restriction settings &raquo; of a managed bot; can only be called by the manager bot*](method/bots.getAccessSettings)

---

##### bots editAccessSettings

:link: [*Edit the access restriction settings &raquo; of a managed bot; can only be called by the manager bot*](method/bots.editAccessSettings)

---

##### bots setJoinChatResults

:link: [*NOTHING*](method/bots.setJoinChatResults)

---

##### bots addUsername

:link: [*NOTHING*](method/bots.addUsername)

---

##### bots removeUsername

:link: [*NOTHING*](method/bots.removeUsername)

---

##### bots setBotSettings

:link: [*NOTHING*](method/bots.setBotSettings)

---

##### bots getProfileWidgetQueryAnswer

:link: [*NOTHING*](method/bots.getProfileWidgetQueryAnswer)

---

##### bots editProfileWidgetData

:link: [*NOTHING*](method/bots.editProfileWidgetData)

---

##### bots editProfileWidgetChatData

:link: [*NOTHING*](method/bots.editProfileWidgetChatData)

---

##### bots getProfileWidgetPublicData

:link: [*NOTHING*](method/bots.getProfileWidgetPublicData)

---

##### payments getPaymentForm

:link: [*Get a payment form*](method/payments.getPaymentForm)

---

##### payments getPaymentReceipt

:link: [*Get payment receipt*](method/payments.getPaymentReceipt)

---

##### payments validateRequestedInfo

:link: [*Submit requested order information for validation*](method/payments.validateRequestedInfo)

---

##### payments sendPaymentForm

:link: [*Send compiled payment form*](method/payments.sendPaymentForm)

---

##### payments getSavedInfo

:link: [*Get saved payment information*](method/payments.getSavedInfo)

---

##### payments clearSavedInfo

:link: [*Clear saved payment information*](method/payments.clearSavedInfo)

---

##### payments getBankCardData

:link: [*Get info about a credit card*](method/payments.getBankCardData)

---

##### payments exportInvoice

:link: [*Generate an invoice deep link*](method/payments.exportInvoice)

---

##### payments assignAppStoreTransaction

:link: [*Informs server about a purchase made through the App Store: for official applications only*](method/payments.assignAppStoreTransaction)

---

##### payments assignPlayMarketTransaction

:link: [*Informs server about a purchase made through the Play Store: for official applications only*](method/payments.assignPlayMarketTransaction)

---

##### payments getPremiumGiftCodeOptions

:link: [*Obtain a list of Telegram Premium giveaway/gift code &raquo; options*](method/payments.getPremiumGiftCodeOptions)

---

##### payments checkGiftCode

:link: [*Obtain information about a Telegram Premium giftcode &raquo;*](method/payments.checkGiftCode)

---

##### payments applyGiftCode

:link: [*Apply a Telegram Premium giftcode &raquo;*](method/payments.applyGiftCode)

---

##### payments getGiveawayInfo

:link: [*Obtain information about a Telegram Premium giveaway &raquo;*](method/payments.getGiveawayInfo)

---

##### payments launchPrepaidGiveaway

:link: [*Launch a prepaid giveaway &raquo;*](method/payments.launchPrepaidGiveaway)

---

##### payments getStarsTopupOptions

:link: [*Obtain a list of Telegram Stars topup options &raquo; as starsTopupOption constructors*](method/payments.getStarsTopupOptions)

---

##### payments getStarsStatus

:link: [*Get the current Telegram Stars balance of the current account \(with peer=inputPeerSelf\), or the stars balance of the bot or channel specified in peer*](method/payments.getStarsStatus)

---

##### payments getStarsTransactions

:link: [*Fetch Telegram Stars transactions*](method/payments.getStarsTransactions)

---

##### payments sendStarsForm

:link: [*Make a payment using Telegram Stars, see here &raquo; for more info*](method/payments.sendStarsForm)

---

##### payments refundStarsCharge

:link: [*Refund a Telegram Stars transaction, see here &raquo; for more info*](method/payments.refundStarsCharge)

---

##### payments getStarsRevenueStats

:link: [*Get Telegram Star revenue statistics &raquo;*](method/payments.getStarsRevenueStats)

---

##### payments getStarsRevenueWithdrawalUrl

:link: [*Withdraw funds from a channel or bot&#039;s star balance &raquo;*](method/payments.getStarsRevenueWithdrawalUrl)

---

##### payments getStarsRevenueAdsAccountUrl

:link: [*Returns a URL for a Telegram Ad platform account that can be used to set up advertisements for channel/bot in peer, paid using the Telegram Stars owned by the specified peer, see here &raquo; for more info*](method/payments.getStarsRevenueAdsAccountUrl)

---

##### payments getStarsTransactionsByID

:link: [*Obtain info about Telegram Star transactions &raquo; using specific transaction IDs*](method/payments.getStarsTransactionsByID)

---

##### payments getStarsGiftOptions

:link: [*Obtain a list of Telegram Stars gift options &raquo; as starsGiftOption constructors*](method/payments.getStarsGiftOptions)

---

##### payments getStarsSubscriptions

:link: [*Obtain a list of active, expired or cancelled Telegram Star subscriptions &raquo;*](method/payments.getStarsSubscriptions)

---

##### payments changeStarsSubscription

:link: [*Activate or deactivate a Telegram Star subscription &raquo;*](method/payments.changeStarsSubscription)

---

##### payments fulfillStarsSubscription

:link: [*Re\-join a private channel associated to an active Telegram Star subscription &raquo;*](method/payments.fulfillStarsSubscription)

---

##### payments getStarsGiveawayOptions

:link: [*Fetch a list of star giveaway options &raquo;*](method/payments.getStarsGiveawayOptions)

---

##### payments getStarGifts

:link: [*Get a list of available gifts, see here &raquo; for more info*](method/payments.getStarGifts)

---

##### payments saveStarGift

:link: [*Display or remove a received or hosted gift &raquo; from our profile*](method/payments.saveStarGift)

---

##### payments convertStarGift

:link: [*Convert a received gift &raquo; into Telegram Stars: this will permanently destroy the gift, converting it into starGift\.convert\_stars Telegram Stars, added to the user&#039;s balance*](method/payments.convertStarGift)

---

##### payments botCancelStarsSubscription

:link: [*Cancel a bot subscription*](method/payments.botCancelStarsSubscription)

---

##### payments getConnectedStarRefBots

:link: [*Fetch all affiliations we have created for a certain peer*](method/payments.getConnectedStarRefBots)

---

##### payments getConnectedStarRefBot

:link: [*Fetch info about a specific bot affiliation &raquo;*](method/payments.getConnectedStarRefBot)

---

##### payments getSuggestedStarRefBots

:link: [*Obtain a list of suggested mini apps with available affiliate programs*](method/payments.getSuggestedStarRefBots)

---

##### payments connectStarRefBot

:link: [*Join a bot&#039;s affiliate program, becoming an affiliate &raquo;*](method/payments.connectStarRefBot)

---

##### payments editConnectedStarRefBot

:link: [*Leave a bot&#039;s affiliate program &raquo;*](method/payments.editConnectedStarRefBot)

---

##### payments getStarGiftUpgradePreview

:link: [*Obtain a preview of the possible attributes \(chosen randomly\) a gift &raquo; can receive after upgrading it to a collectible gift &raquo;, see here &raquo; for more info*](method/payments.getStarGiftUpgradePreview)

---

##### payments upgradeStarGift

:link: [*Upgrade a gift to a collectible gift: can only be used if the upgrade was already paid by the gift sender; see here &raquo; for more info on the full flow \(including the different flow to use in case the upgrade was not paid by the gift sender\)*](method/payments.upgradeStarGift)

---

##### payments transferStarGift

:link: [*Transfer a collectible gift to another user or channel: can only be used if transfer is free \(i\.e\. messageActionStarGiftUnique\.transfer\_stars is not set\); see here &raquo; for more info on the full flow \(including the different flow to use in case the transfer isn&#039;t free\)*](method/payments.transferStarGift)

---

##### payments getUniqueStarGift

:link: [*Obtain info about a collectible gift &raquo; using a slug obtained from a collectible gift link &raquo;*](method/payments.getUniqueStarGift)

---

##### payments getSavedStarGifts

:link: [*Fetch the full list of gifts &raquo; owned, received or hosted &raquo; by a peer*](method/payments.getSavedStarGifts)

---

##### payments getSavedStarGift

:link: [*Fetch info about specific gifts owned by a peer we control*](method/payments.getSavedStarGift)

---

##### payments getStarGiftWithdrawalUrl

:link: [*Convert a collectible gift &raquo; to an NFT on the TON blockchain*](method/payments.getStarGiftWithdrawalUrl)

---

##### payments toggleChatStarGiftNotifications

:link: [*Enables or disables the reception of notifications every time a gift &raquo; is received by the specified channel, can only be invoked by admins with post\_messages admin rights*](method/payments.toggleChatStarGiftNotifications)

---

##### payments toggleStarGiftsPinnedToTop

:link: [*Pins a received gift on top of the profile of the user or owned channels by using payments\.toggleStarGiftsPinnedToTop*](method/payments.toggleStarGiftsPinnedToTop)

---

##### payments canPurchaseStore

:link: [*Checks whether a purchase is possible\. Must be called before in\-store purchase, official apps only*](method/payments.canPurchaseStore)

---

##### payments getResaleStarGifts

:link: [*Get collectible gifts of a specific type currently on resale, see here &raquo; for more info*](method/payments.getResaleStarGifts)

---

##### payments updateStarGiftPrice

:link: [*A collectible gift we own &raquo; can be put up for sale on the gift marketplace &raquo; with this method, see here &raquo; for more info*](method/payments.updateStarGiftPrice)

---

##### payments createStarGiftCollection

:link: [*Create a star gift collection &raquo;*](method/payments.createStarGiftCollection)

---

##### payments updateStarGiftCollection

:link: [*Add or remove gifts from a star gift collection &raquo;, or rename the collection*](method/payments.updateStarGiftCollection)

---

##### payments reorderStarGiftCollections

:link: [*Reorder the star gift collections &raquo; on an owned peer&#039;s profile*](method/payments.reorderStarGiftCollections)

---

##### payments deleteStarGiftCollection

:link: [*Delete a star gift collection &raquo;*](method/payments.deleteStarGiftCollection)

---

##### payments getStarGiftCollections

:link: [*Fetches all star gift collections &raquo; of a peer*](method/payments.getStarGiftCollections)

---

##### payments getUniqueStarGiftValueInfo

:link: [*Get information about the value of a collectible gift &raquo;*](method/payments.getUniqueStarGiftValueInfo)

---

##### payments checkCanSendGift

:link: [*Check if the specified gift &raquo; can be sent*](method/payments.checkCanSendGift)

---

##### payments getStarGiftAuctionState

:link: [*Returns info about a collectible gift auction &raquo;; also subscribes the user to auction updates, see here &raquo; for more info on the full flow*](method/payments.getStarGiftAuctionState)

---

##### payments getStarGiftAuctionAcquiredGifts

:link: [*Fetches all the gifts that the current user won in an auction*](method/payments.getStarGiftAuctionAcquiredGifts)

---

##### payments getStarGiftActiveAuctions

:link: [*Fetches all currently active gift auctions the user has ever bid on \(including auctions where the user was outbid and their bid was returned\), as long as the auction hasn&#039;t ended yet*](method/payments.getStarGiftActiveAuctions)

---

##### payments resolveStarGiftOffer

:link: [*Accept or decline a previously received collectible gift purchase offer &raquo;, see here &raquo; for the full flow*](method/payments.resolveStarGiftOffer)

---

##### payments sendStarGiftOffer

:link: [*Send an offer to purchase a collectible gift &raquo;, see here &raquo; for the full flow*](method/payments.sendStarGiftOffer)

---

##### payments getStarGiftUpgradeAttributes

:link: [*Obtains the full list of just the collectible attributes that may appear for a gift type once it&#039;s upgraded to a collectible gift &raquo;*](method/payments.getStarGiftUpgradeAttributes)

---

##### payments getCraftStarGifts

:link: [*Obtain owned collectible gifts &raquo; of a specific type that can be used for crafting &raquo;*](method/payments.getCraftStarGifts)

---

##### payments craftStarGift

:link: [*Craft a new collectible gift &raquo; by combining 1 to 4 owned collectible gifts of the same base gift type*](method/payments.craftStarGift)

---

##### payments getCurrencyRates

:link: [*NOTHING*](method/payments.getCurrencyRates)

---

##### payments getOnrampProviders

:link: [*NOTHING*](method/payments.getOnrampProviders)

---

##### payments getOnrampBaseCurrencies

:link: [*NOTHING*](method/payments.getOnrampBaseCurrencies)

---

##### payments getOnrampAvailability

:link: [*NOTHING*](method/payments.getOnrampAvailability)

---

##### payments getOnrampLimits

:link: [*NOTHING*](method/payments.getOnrampLimits)

---

##### payments getOnrampQuote

:link: [*NOTHING*](method/payments.getOnrampQuote)

---

##### payments createOnrampSession

:link: [*NOTHING*](method/payments.createOnrampSession)

---

##### payments withdrawStarGift

:link: [*NOTHING*](method/payments.withdrawStarGift)

---

##### payments depositStarGift

:link: [*NOTHING*](method/payments.depositStarGift)

---

##### payments displayStarGift

:link: [*NOTHING*](method/payments.displayStarGift)

---

##### payments deleteStarGift

:link: [*NOTHING*](method/payments.deleteStarGift)

---

##### payments withdrawStarsRevenueToWallet

:link: [*NOTHING*](method/payments.withdrawStarsRevenueToWallet)

---

##### payments buyStarGiftOnchain

:link: [*NOTHING*](method/payments.buyStarGiftOnchain)

---

##### payments updateStarGiftOnchainPrice

:link: [*NOTHING*](method/payments.updateStarGiftOnchainPrice)

---

##### payments cancelStarGiftOnchainSale

:link: [*NOTHING*](method/payments.cancelStarGiftOnchainSale)

---

##### payments sendStarGiftOnchainOffer

:link: [*NOTHING*](method/payments.sendStarGiftOnchainOffer)

---

##### payments acceptStarGiftOnchainOffer

:link: [*NOTHING*](method/payments.acceptStarGiftOnchainOffer)

---

##### payments declineStarGiftOnchainOffer

:link: [*NOTHING*](method/payments.declineStarGiftOnchainOffer)

---

##### payments cancelStarGiftOnchainOffer

:link: [*NOTHING*](method/payments.cancelStarGiftOnchainOffer)

---

##### payments getResaleStarGiftsMerged

:link: [*NOTHING*](method/payments.getResaleStarGiftsMerged)

---

##### stickers createStickerSet

:link: [*Create a stickerset*](method/stickers.createStickerSet)

---

##### stickers removeStickerFromSet

:link: [*Remove a sticker from the set where it belongs\. The sticker set must have been created by the current user/bot*](method/stickers.removeStickerFromSet)

---

##### stickers changeStickerPosition

:link: [*Changes the absolute position of a sticker in the set to which it belongs\. The sticker set must have been created by the current user/bot*](method/stickers.changeStickerPosition)

---

##### stickers addStickerToSet

:link: [*Add a sticker to a stickerset\. The sticker set must have been created by the current user/bot*](method/stickers.addStickerToSet)

---

##### stickers setStickerSetThumb

:link: [*Set stickerset thumbnail*](method/stickers.setStickerSetThumb)

---

##### stickers checkShortName

:link: [*Check whether the given short name is available*](method/stickers.checkShortName)

---

##### stickers suggestShortName

:link: [*Suggests a short name for a given stickerpack name*](method/stickers.suggestShortName)

---

##### stickers changeSticker

:link: [*Update the keywords, emojis or mask coordinates of a sticker*](method/stickers.changeSticker)

---

##### stickers renameStickerSet

:link: [*Renames a stickerset*](method/stickers.renameStickerSet)

---

##### stickers deleteStickerSet

:link: [*Deletes a stickerset we created*](method/stickers.deleteStickerSet)

---

##### stickers replaceSticker

:link: [*Replace a sticker in a stickerset &raquo;*](method/stickers.replaceSticker)

---

##### phone getCallConfig

:link: [*DEPRECATED: Get phone call configuration to be passed to the libtgvoip \(deprecated\) shared config*](method/phone.getCallConfig)

---

##### phone requestCall

:link: [*Start a telegram phone call, see here &raquo; for more info on the full flow*](method/phone.requestCall)

---

##### phone acceptCall

:link: [*Accept incoming call, see here &raquo; for more info on the full flow*](method/phone.acceptCall)

---

##### phone confirmCall

:link: [*Complete phone call E2E encryption key exchange &raquo;, see here &raquo; for more info on the full flow*](method/phone.confirmCall)

---

##### phone receivedCall

:link: [*Optional: notify the server that the user is currently busy in a call: this will automatically refuse all incoming phone calls until the current phone call is ended, see here &raquo; for more info on the full flow*](method/phone.receivedCall)

---

##### phone discardCall

:link: [*Refuse or end running call, see here &raquo; for more info on the full flow*](method/phone.discardCall)

---

##### phone setCallRating

:link: [*Rate a call, returns info about the rating message sent to the official VoIP bot, see here &raquo; for more info on the full flow*](method/phone.setCallRating)

---

##### phone saveCallDebug

:link: [*Send phone call debug data to server*](method/phone.saveCallDebug)

---

##### phone sendSignalingData

:link: [*Send VoIP signaling data for an ongoing phone call*](method/phone.sendSignalingData)

---

##### phone createGroupCall

:link: [*Create a video chat or livestream, see here &raquo; for the full flow*](method/phone.createGroupCall)

---

##### phone joinGroupCall

:link: [*Join any group call type &raquo;\. Conference calls additionally require the E2E joining flow &raquo;*](method/phone.joinGroupCall)

---

##### phone leaveGroupCall

:link: [*Leave a group call without ending it for other participants\. This method can be used with all group call types, see here &raquo; for more info*](method/phone.leaveGroupCall)

---

##### phone inviteToGroupCall

:link: [*Invite a set of users to a video chat/livestream &raquo;; cannot be used for live stories &raquo; or conference calls &raquo;*](method/phone.inviteToGroupCall)

---

##### phone discardGroupCall

:link: [*Terminate a group call, ending the room for all participants\. This method can be used with all group call types, see here &raquo; for more info*](method/phone.discardGroupCall)

---

##### phone toggleGroupCallSettings

:link: [*Change group call settings\. Each setting supports different group call types, see here &raquo; for more info*](method/phone.toggleGroupCallSettings)

---

##### phone getGroupCall

:link: [*Get info about a group call and its participants*](method/phone.getGroupCall)

---

##### phone getGroupParticipants

:link: [*Get group call participants*](method/phone.getGroupParticipants)

---

##### phone checkGroupCall

:link: [*Check which of the specified source IDs the server still recognizes as joined to a group call\. This method can be used with all group call types, see here &raquo; for more info*](method/phone.checkGroupCall)

---

##### phone toggleGroupCallRecord

:link: [*Start or stop recording a video chat/livestream, see here &raquo; for more info\. The recorded audio and video streams will be automatically sent to Saved Messages \(the chat with ourselves\)*](method/phone.toggleGroupCallRecord)

---

##### phone editGroupCallParticipant

:link: [*Edit information about a participant of a non\-RTMP video chat/livestream or conference\. The raise\_hand field is only supported in video chats/livestreams, see here &raquo; for more info*](method/phone.editGroupCallParticipant)

---

##### phone editGroupCallTitle

:link: [*Edit the title of a video chat or livestream\. This method cannot be used with live stories or conferences, see here &raquo; for more info*](method/phone.editGroupCallTitle)

---

##### phone getGroupCallJoinAs

:link: [*Get a list of peers that can be used to join a video chat or livestream &raquo;, presenting yourself as a specific user/channel*](method/phone.getGroupCallJoinAs)

---

##### phone exportGroupCallInvite

:link: [*Get an invite link for a public video chat/livestream &raquo;*](method/phone.exportGroupCallInvite)

---

##### phone toggleGroupCallStartSubscription

:link: [*Subscribe or unsubscribe to a scheduled group call*](method/phone.toggleGroupCallStartSubscription)

---

##### phone startScheduledGroupCall

:link: [*Start a scheduled group call*](method/phone.startScheduledGroupCall)

---

##### phone saveDefaultGroupCallJoinAs

:link: [*Set the default peer used to join a video chat/livestream &raquo; associated with a specific dialog*](method/phone.saveDefaultGroupCallJoinAs)

---

##### phone joinGroupCallPresentation

:link: [*Start screen sharing in a non\-RTMP video chat/livestream or conference\. Presentations are not supported in live stories or RTMP\-mode video chats/livestreams, see here &raquo; for more info*](method/phone.joinGroupCallPresentation)

---

##### phone leaveGroupCallPresentation

:link: [*Stop screen sharing in a non\-RTMP video chat/livestream or conference\. Presentations are not supported in live stories or RTMP\-mode video chats/livestreams, see here &raquo; for more info*](method/phone.leaveGroupCallPresentation)

---

##### phone getGroupCallStreamChannels

:link: [*Get the available stream channels and current playback timestamp of an RTMP\-mode video chat, livestream or live story, see here &raquo; for the full flow\.
The group call must be joined before invoking this method\. Send the request to the media DC specified by groupCall\.stream\_dc\_id*](method/phone.getGroupCallStreamChannels)

---

##### phone getGroupCallStreamRtmpUrl

:link: [*Get the RTMP URL and stream key used by the single external streamer that publishes all audio and video for an RTMP\-mode video chat, livestream or live story*](method/phone.getGroupCallStreamRtmpUrl)

---

##### phone saveCallLog

:link: [*Deprecated: send libtgvoip phone call debug information*](method/phone.saveCallLog)

---

##### phone createConferenceCall

:link: [*Create and optionally join a new conference call &raquo;*](method/phone.createConferenceCall)

---

##### phone deleteConferenceCallParticipants

:link: [*Remove participants from a conference call &raquo;*](method/phone.deleteConferenceCallParticipants)

---

##### phone sendConferenceCallBroadcast

:link: [*Submit a verification message to conference call subchain 1, see subchains &raquo;*](method/phone.sendConferenceCallBroadcast)

---

##### phone inviteConferenceCallParticipant

:link: [*Invite a user to a conference call*](method/phone.inviteConferenceCallParticipant)

---

##### phone declineConferenceCallInvite

:link: [*Decline a conference call invite*](method/phone.declineConferenceCallInvite)

---

##### phone getGroupCallChainBlocks

:link: [*Fetch blocks from a conference call subchain &raquo;; handle the returned updateGroupCallChainBlocks as specified here &raquo;*](method/phone.getGroupCallChainBlocks)

---

##### phone sendGroupCallMessage

:link: [*Send an in\-call message to all participants of a video chat/livestream or live story, including in RTMP mode, see here &raquo; for more info*](method/phone.sendGroupCallMessage)

---

##### phone sendGroupCallEncryptedMessage

:link: [*Send an E2E\-encrypted message or emoji reaction to all participants of a conference call\. This method can only be used with conferences; see here &raquo; for the serialization and encryption process*](method/phone.sendGroupCallEncryptedMessage)

---

##### phone deleteGroupCallMessages

:link: [*Delete specific messages from the in\-call message overlay &raquo; of a video chat/livestream or live story, including in RTMP mode*](method/phone.deleteGroupCallMessages)

---

##### phone deleteGroupCallParticipantMessages

:link: [*As an admin, delete all messages from a specific participant in the in\-call message overlay &raquo; of a video chat/livestream or live story, including in RTMP mode*](method/phone.deleteGroupCallParticipantMessages)

---

##### phone getGroupCallStars

:link: [*Fetch a live story&#039;s total donations and top donors, see paid live story donations &raquo;*](method/phone.getGroupCallStars)

---

##### phone saveDefaultSendAs

:link: [*Save the default peer displayed as the author of live story comments and reactions, see in\-call messages &raquo;*](method/phone.saveDefaultSendAs)

---

##### langpack getLangPack

:link: [*Get localization pack strings*](method/langpack.getLangPack)

---

##### langpack getStrings

:link: [*Get strings from a language pack*](method/langpack.getStrings)

---

##### langpack getDifference

:link: [*Get new strings in language pack*](method/langpack.getDifference)

---

##### langpack getLanguages

:link: [*Get information about all languages in a localization pack*](method/langpack.getLanguages)

---

##### langpack getLanguage

:link: [*Get information about a language in a localization pack*](method/langpack.getLanguage)

---

##### folders editPeerFolders

:link: [*Edit peers in peer folder*](method/folders.editPeerFolders)

---

##### stats getBroadcastStats

:link: [*Get channel statistics*](method/stats.getBroadcastStats)

---

##### stats loadAsyncGraph

:link: [*Load channel statistics graph asynchronously*](method/stats.loadAsyncGraph)

---

##### stats getMegagroupStats

:link: [*Get supergroup statistics*](method/stats.getMegagroupStats)

---

##### stats getMessagePublicForwards

:link: [*Obtains a list of messages, indicating to which other public channels was a channel message forwarded\.
Will return a list of messages with peer\_id equal to the public channel to which this message was forwarded*](method/stats.getMessagePublicForwards)

---

##### stats getMessageStats

:link: [*Get message statistics*](method/stats.getMessageStats)

---

##### stats getStoryStats

:link: [*Get statistics for a certain story*](method/stats.getStoryStats)

---

##### stats getStoryPublicForwards

:link: [*Obtain forwards of a story as a message to public chats and reposts by public channels*](method/stats.getStoryPublicForwards)

---

##### stats getPollStats

:link: [*Get statistics for a poll sent in a message*](method/stats.getPollStats)

---

##### chatlists exportChatlistInvite

:link: [*Export a folder &raquo;, creating a chat folder deep link &raquo;*](method/chatlists.exportChatlistInvite)

---

##### chatlists deleteExportedInvite

:link: [*Delete a previously created chat folder deep link &raquo;*](method/chatlists.deleteExportedInvite)

---

##### chatlists editExportedInvite

:link: [*Edit a chat folder deep link &raquo;*](method/chatlists.editExportedInvite)

---

##### chatlists getExportedInvites

:link: [*List all chat folder deep links &raquo; associated to a folder*](method/chatlists.getExportedInvites)

---

##### chatlists checkChatlistInvite

:link: [*Obtain information about a chat folder deep link &raquo;*](method/chatlists.checkChatlistInvite)

---

##### chatlists joinChatlistInvite

:link: [*Import a chat folder deep link &raquo;, joining some or all the chats in the folder*](method/chatlists.joinChatlistInvite)

---

##### chatlists getChatlistUpdates

:link: [*Fetch new chats associated with an imported chat folder deep link &raquo;\. Must be invoked at most every chatlist\_update\_period seconds \(as per the related client configuration parameter &raquo;\)*](method/chatlists.getChatlistUpdates)

---

##### chatlists joinChatlistUpdates

:link: [*Join channels and supergroups recently added to a chat folder deep link &raquo;*](method/chatlists.joinChatlistUpdates)

---

##### chatlists hideChatlistUpdates

:link: [*Dismiss new pending peers recently added to a chat folder deep link &raquo;*](method/chatlists.hideChatlistUpdates)

---

##### chatlists getLeaveChatlistSuggestions

:link: [*Returns identifiers of pinned or always included chats from a chat folder imported using a chat folder deep link &raquo;, which are suggested to be left when the chat folder is deleted*](method/chatlists.getLeaveChatlistSuggestions)

---

##### chatlists leaveChatlist

:link: [*Delete a folder imported using a chat folder deep link &raquo;*](method/chatlists.leaveChatlist)

---

##### stories canSendStory

:link: [*Check whether we can post stories as the specified peer*](method/stories.canSendStory)

---

##### stories sendStory

:link: [*Uploads a Telegram Story*](method/stories.sendStory)

---

##### stories editStory

:link: [*Edit an uploaded story*](method/stories.editStory)

---

##### stories deleteStories

:link: [*Deletes some posted stories*](method/stories.deleteStories)

---

##### stories togglePinned

:link: [*Pin or unpin one or more stories*](method/stories.togglePinned)

---

##### stories getAllStories

:link: [*Fetch the List of active \(or active and hidden\) stories, see here &raquo; for more info on watching stories*](method/stories.getAllStories)

---

##### stories getPinnedStories

:link: [*Fetch the stories pinned on a peer&#039;s profile*](method/stories.getPinnedStories)

---

##### stories getStoriesArchive

:link: [*Fetch the story archive &raquo; of a peer we control*](method/stories.getStoriesArchive)

---

##### stories getStoriesByID

:link: [*Obtain full info about a set of stories by their IDs*](method/stories.getStoriesByID)

---

##### stories toggleAllStoriesHidden

:link: [*Hide the active stories of a specific peer, preventing them from being displayed on the action bar on the homescreen*](method/stories.toggleAllStoriesHidden)

---

##### stories readStories

:link: [*Mark all stories up to a certain ID as read, for a given peer; will emit an updateReadStories update to all logged\-in sessions*](method/stories.readStories)

---

##### stories incrementStoryViews

:link: [*Increment the view counter of one or more stories*](method/stories.incrementStoryViews)

---

##### stories getStoryViewsList

:link: [*Obtain the list of users that have viewed a specific story we posted*](method/stories.getStoryViewsList)

---

##### stories getStoriesViews

:link: [*Obtain info about the view count, forward count, reactions and recent viewers of one or more stories*](method/stories.getStoriesViews)

---

##### stories exportStoryLink

:link: [*Generate a story deep link for a specific story*](method/stories.exportStoryLink)

---

##### stories report

:link: [*Report a story*](method/stories.report)

---

##### stories activateStealthMode

:link: [*Activates stories stealth mode, see here &raquo; for more info*](method/stories.activateStealthMode)

---

##### stories sendReaction

:link: [*React to a story*](method/stories.sendReaction)

---

##### stories getPeerStories

:link: [*Fetch the full active story list of a specific peer*](method/stories.getPeerStories)

---

##### stories getAllReadPeerStories

:link: [*Obtain the latest read story ID for all peers when first logging in, returned as a list of updateReadStories updates, see here &raquo; for more info*](method/stories.getAllReadPeerStories)

---

##### stories getPeerMaxIDs

:link: [*Get compact active story summaries &raquo; for a set of peers*](method/stories.getPeerMaxIDs)

---

##### stories getChatsToSend

:link: [*Obtain a list of channels where the user can post stories*](method/stories.getChatsToSend)

---

##### stories togglePeerStoriesHidden

:link: [*Hide the active stories of a user, preventing them from being displayed on the action bar on the homescreen, see here &raquo; for more info*](method/stories.togglePeerStoriesHidden)

---

##### stories getStoryReactionsList

:link: [*Get the reaction and interaction list of a story posted to a channel, along with the sender of each reaction*](method/stories.getStoryReactionsList)

---

##### stories togglePinnedToTop

:link: [*Pin some stories to the top of the profile, see here &raquo; for more info*](method/stories.togglePinnedToTop)

---

##### stories searchPosts

:link: [*Globally search for stories using a hashtag or a location media area, see here &raquo; for more info on the full flow*](method/stories.searchPosts)

---

##### stories createAlbum

:link: [*Creates a story album*](method/stories.createAlbum)

---

##### stories updateAlbum

:link: [*Rename a story albums &raquo;, or add, delete or reorder stories in it*](method/stories.updateAlbum)

---

##### stories reorderAlbums

:link: [*Reorder story albums on a profile &raquo;*](method/stories.reorderAlbums)

---

##### stories deleteAlbum

:link: [*Delete a story album*](method/stories.deleteAlbum)

---

##### stories getAlbums

:link: [*Get story albums created by a peer*](method/stories.getAlbums)

---

##### stories getAlbumStories

:link: [*Get stories in a story album &raquo;*](method/stories.getAlbumStories)

---

##### stories startLive

:link: [*Start a live story, optionally using RTMP livestream mode, see here &raquo; for the full flow*](method/stories.startLive)

---

##### premium getBoostsList

:link: [*Obtains info about the boosts that were applied to a certain channel or supergroup \(admins only\)*](method/premium.getBoostsList)

---

##### premium getMyBoosts

:link: [*Obtain which peers are we currently boosting, and how many boost slots we have left*](method/premium.getMyBoosts)

---

##### premium applyBoost

:link: [*Apply one or more boosts &raquo; to a peer*](method/premium.applyBoost)

---

##### premium getBoostsStatus

:link: [*Gets the current number of boosts of a channel/supergroup*](method/premium.getBoostsStatus)

---

##### premium getUserBoosts

:link: [*Returns the lists of boost that were applied to a channel/supergroup by a specific user \(admins only\)*](method/premium.getUserBoosts)

---

##### smsjobs isEligibleToJoin

:link: [*Check if we can process SMS jobs \(official clients only\)*](method/smsjobs.isEligibleToJoin)

---

##### smsjobs join

:link: [*Enable SMS jobs \(official clients only\)*](method/smsjobs.join)

---

##### smsjobs leave

:link: [*Disable SMS jobs \(official clients only\)*](method/smsjobs.leave)

---

##### smsjobs updateSettings

:link: [*Update SMS job settings \(official clients only\)*](method/smsjobs.updateSettings)

---

##### smsjobs getStatus

:link: [*Get SMS jobs status \(official clients only\)*](method/smsjobs.getStatus)

---

##### smsjobs getSmsJob

:link: [*Get info about an SMS job \(official clients only\)*](method/smsjobs.getSmsJob)

---

##### smsjobs finishJob

:link: [*Finish an SMS job \(official clients only\)*](method/smsjobs.finishJob)

---

##### fragment getCollectibleInfo

:link: [*Fetch information about a fragment collectible, see here &raquo; for more info on the full flow*](method/fragment.getCollectibleInfo)

---

##### aicompose createTone

:link: [*Create a new custom AI composer tone &raquo;*](method/aicompose.createTone)

---

##### aicompose updateTone

:link: [*Edit a custom AI composer tone &raquo; previously created by the current user\. Only the fields whose flag is set will be modified*](method/aicompose.updateTone)

---

##### aicompose saveTone

:link: [*Install or uninstall an AI composer tone &raquo;, adding it to or removing it from the list of saved tones of the current user*](method/aicompose.saveTone)

---

##### aicompose deleteTone

:link: [*Permanently delete a custom AI composer tone &raquo; created by the current user*](method/aicompose.deleteTone)

---

##### aicompose getTone

:link: [*Fetch information about a single AI composer tone &raquo;, for example to resolve a shared tone deep link*](method/aicompose.getTone)

---

##### aicompose getTones

:link: [*Fetch the list of saved AI composer tones &raquo; of the current user*](method/aicompose.getTones)

---

##### aicompose getToneExample

:link: [*Fetch an example showing how an AI composer tone &raquo; rephrases a sample message, used as a preview in the tone picker*](method/aicompose.getToneExample)

---

##### aicompose setChatStyle

:link: [*NOTHING*](method/aicompose.setChatStyle)

---

##### communities create

:link: [*NOTHING*](method/communities.create)

---

##### communities togglePeerLink

:link: [*NOTHING*](method/communities.togglePeerLink)

---

##### communities getJoinedCommunities

:link: [*NOTHING*](method/communities.getJoinedCommunities)

---

##### communities toggleCommunityCollapsedInDialogs

:link: [*NOTHING*](method/communities.toggleCommunityCollapsedInDialogs)

---

##### communities getPeerLinkRequests

:link: [*NOTHING*](method/communities.getPeerLinkRequests)

---

##### communities togglePeerLinkRequestApproval

:link: [*NOTHING*](method/communities.togglePeerLinkRequestApproval)

---

##### communities toggleAllPeerLinkRequestApproval

:link: [*NOTHING*](method/communities.toggleAllPeerLinkRequestApproval)

---

##### communities toggleParticipantBanned

:link: [*NOTHING*](method/communities.toggleParticipantBanned)

---

##### communities getParticipantJoinedChats

:link: [*NOTHING*](method/communities.getParticipantJoinedChats)

---

##### ephemeral sendMessage

:link: [*NOTHING*](method/ephemeral.sendMessage)

---

##### ephemeral deleteMessage

:link: [*NOTHING*](method/ephemeral.deleteMessage)

---

##### ephemeral reportMessage

:link: [*NOTHING*](method/ephemeral.reportMessage)

---

##### ephemeral getCallbackAnswer

:link: [*NOTHING*](method/ephemeral.getCallbackAnswer)

---

##### ephemeral editMessage

:link: [*NOTHING*](method/ephemeral.editMessage)

---

##### ephemeral deleteWelcomeMessage

:link: [*NOTHING*](method/ephemeral.deleteWelcomeMessage)

---

##### ephemeral deleteAllWelcomeMessages

:link: [*NOTHING*](method/ephemeral.deleteAllWelcomeMessages)

---

##### ephemeral getWelcomeMessages

:link: [*NOTHING*](method/ephemeral.getWelcomeMessages)

---

##### toncenter performApiRequest

:link: [*NOTHING*](method/toncenter.performApiRequest)

---

##### toncenter getStreamingUrl

:link: [*NOTHING*](method/toncenter.getStreamingUrl)

---

##### wallet getState

:link: [*NOTHING*](method/wallet.getState)

---

##### wallet getUserAddresses

:link: [*NOTHING*](method/wallet.getUserAddresses)

---

##### wallet getTransactions

:link: [*NOTHING*](method/wallet.getTransactions)

---

##### wallet getTransactionsByIDs

:link: [*NOTHING*](method/wallet.getTransactionsByIDs)

---

##### wallet getTransactionsByMsgHash

:link: [*NOTHING*](method/wallet.getTransactionsByMsgHash)

---

##### wallet exportSecretPhrase

:link: [*NOTHING*](method/wallet.exportSecretPhrase)

---

##### wallet fetchEncryptedSecretPhrasePart

:link: [*NOTHING*](method/wallet.fetchEncryptedSecretPhrasePart)

---

##### wallet replaceWallet

:link: [*NOTHING*](method/wallet.replaceWallet)

---

##### wallet disableBackup

:link: [*NOTHING*](method/wallet.disableBackup)

---

##### wallet getBackupHolderDcs

:link: [*NOTHING*](method/wallet.getBackupHolderDcs)

---

##### wallet enableBackup

:link: [*NOTHING*](method/wallet.enableBackup)

---

##### wallet getProofChallenge

:link: [*NOTHING*](method/wallet.getProofChallenge)

---

##### wallet sendTransfer

:link: [*NOTHING*](method/wallet.sendTransfer)

---

##### wallet getGaslessInfo

:link: [*NOTHING*](method/wallet.getGaslessInfo)

---

##### wallet getExistingWaltBalance

:link: [*NOTHING*](method/wallet.getExistingWaltBalance)

---

##### wallet getNfts

:link: [*NOTHING*](method/wallet.getNfts)

---

##### wallet tonConnectCreateSession

:link: [*NOTHING*](method/wallet.tonConnectCreateSession)

---

##### wallet tonConnectRegisterKey

:link: [*NOTHING*](method/wallet.tonConnectRegisterKey)

---

##### wallet tonConnectSubmitConnectResult

:link: [*NOTHING*](method/wallet.tonConnectSubmitConnectResult)

---

##### wallet tonConnectGetPending

:link: [*NOTHING*](method/wallet.tonConnectGetPending)

---

##### wallet tonConnectClaimRequest

:link: [*NOTHING*](method/wallet.tonConnectClaimRequest)

---

##### wallet tonConnectSubmitResponse

:link: [*NOTHING*](method/wallet.tonConnectSubmitResponse)

---

##### wallet tonConnectNextEventId

:link: [*NOTHING*](method/wallet.tonConnectNextEventId)

---

##### wallet tonConnectCloseSession

:link: [*NOTHING*](method/wallet.tonConnectCloseSession)

---

##### wallet tonConnectGetSessions

:link: [*NOTHING*](method/wallet.tonConnectGetSessions)

---

##### wallet setCardStickers

:link: [*NOTHING*](method/wallet.setCardStickers)

---

##### wallet getStakingInfo

:link: [*NOTHING*](method/wallet.getStakingInfo)

---

##### wallet stake

:link: [*NOTHING*](method/wallet.stake)

---

##### wallet unstake

:link: [*NOTHING*](method/wallet.unstake)

---

##### feed getFeed

:link: [*NOTHING*](method/feed.getFeed)

---

##### feed readFeed

:link: [*NOTHING*](method/feed.readFeed)

---

##### feed getForYou

:link: [*NOTHING*](method/feed.getForYou)

---

##### feed getInterestCategories

:link: [*NOTHING*](method/feed.getInterestCategories)

---

##### feed setInterestCategories

:link: [*NOTHING*](method/feed.setInterestCategories)

---

##### feed likePost

:link: [*NOTHING*](method/feed.likePost)

---

##### feed dislikePost

:link: [*NOTHING*](method/feed.dislikePost)

---

##### feed getSponsoredMessages

:link: [*NOTHING*](method/feed.getSponsoredMessages)

---

##### feed getSettings

:link: [*NOTHING*](method/feed.getSettings)

---

##### feed setSelectedTab

:link: [*NOTHING*](method/feed.setSelectedTab)

---

##### feed setExpandedView

:link: [*NOTHING*](method/feed.setExpandedView)

---

##### feed setForYouSettings

:link: [*NOTHING*](method/feed.setForYouSettings)

---

##### feed translatePosts

:link: [*NOTHING*](method/feed.translatePosts)

---

##### feed getHiddenChannels

:link: [*NOTHING*](method/feed.getHiddenChannels)

---

##### feed setChannelHidden

:link: [*NOTHING*](method/feed.setChannelHidden)