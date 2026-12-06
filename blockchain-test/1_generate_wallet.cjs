// 1_generate_wallet.js
// Lance ça toi-même, sur ton PC : node 1_generate_wallet.js
// Rien n'est envoyé nulle part, tout se passe localement sur ta machine.

const { ethers } = require('ethers');
const wallet = ethers.Wallet.createRandom();

console.log('=================================================');
console.log('📬 Ton adresse publique (à copier dans le faucet) :');
console.log(wallet.address);
console.log('');
console.log('🔑 Ta clé privée (GARDE-LA SECRÈTE, ne la partage jamais) :');
console.log(wallet.privateKey);
console.log('=================================================');
