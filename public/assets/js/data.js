const DESTINATIONS = [
  { name: "Guwahati", subtitle: "City • Culture • Stay", image: "assets/images/stay-brahmaputra.jpg" },
  { name: "Kaziranga", subtitle: "Wildlife • Nature • Safari", image: "assets/images/stay-kaziranga.jpg" },
  { name: "Majuli", subtitle: "River Island • Culture • Art", image: "assets/images/stay-majuli.jpg" },
  { name: "Haflong", subtitle: "Hills • Lakes • Serenity", image: "assets/images/hero-assam.jpg" },
  { name: "Sivasagar", subtitle: "Heritage • History • Temples", image: "assets/images/stay-teagarden.jpg" },
  { name: "Tezpur", subtitle: "Rivers • Ruins • Nature", image: "assets/images/stay-brahmaputra.jpg" }
];

const STAYS = [
  {
    id: 1,
    title: "Brahmaputra Riverside Stay",
    location: "Guwahati, Assam",
    destination: "Guwahati",
    type: "Homestay",
    rooms: 3,
    guests: 6,
    bathrooms: 3,
    tag: "River View",
    price: 3500,
    rating: 4.8,
    reviews: 124,
    image: "assets/images/stay-brahmaputra.jpg",
    gallery: [
      "assets/images/stay-brahmaputra.jpg",
      "assets/images/hero-assam.jpg",
      "assets/images/stay-teagarden.jpg",
      "assets/images/stay-majuli.jpg",
      "assets/images/stay-kaziranga.jpg"
    ],
    amenities: ["Wi-Fi", "Air Conditioning", "Kitchen", "Parking", "Pet Friendly", "Home-cooked Meals"],
    description: "A peaceful riverside homestay in Guwahati, offering a perfect blend of comfort, nature and authentic Assamese hospitality. Enjoy stunning Brahmaputra views, home-cooked meals and a calm, green environment."
  },
  {
    id: 2,
    title: "Tea Garden Homestay",
    location: "Jorhat, Assam",
    destination: "Jorhat",
    type: "Heritage Stay",
    rooms: 2,
    guests: 4,
    bathrooms: 2,
    tag: "Tea Garden",
    price: 4200,
    rating: 4.9,
    reviews: 89,
    image: "assets/images/stay-teagarden.jpg",
    gallery: [
      "assets/images/stay-teagarden.jpg",
      "assets/images/hero-assam.jpg",
      "assets/images/stay-brahmaputra.jpg",
      "assets/images/stay-majuli.jpg",
      "assets/images/stay-kaziranga.jpg"
    ],
    amenities: ["Wi-Fi", "Air Conditioning", "Parking", "Tea Tasting", "Home-cooked Meals"],
    description: "Wake up to misty tea bushes and birdsong in this heritage Jorhat estate cottage. Includes guided morning tea walks and traditional Assamese thali."
  },
  {
    id: 3,
    title: "Majuli Heritage Home",
    location: "Majuli, Assam",
    destination: "Majuli",
    type: "Cottage",
    rooms: 4,
    guests: 8,
    bathrooms: 3,
    tag: "Cultural Stay",
    price: 3800,
    rating: 4.7,
    reviews: 56,
    image: "assets/images/stay-majuli.jpg",
    gallery: [
      "assets/images/stay-majuli.jpg",
      "assets/images/stay-brahmaputra.jpg",
      "assets/images/hero-assam.jpg",
      "assets/images/stay-teagarden.jpg",
      "assets/images/stay-kaziranga.jpg"
    ],
    amenities: ["Wi-Fi", "Kitchen", "Pet Friendly", "Bicycle Rental", "Cultural Tours"],
    description: "Experience the world's largest river island in an authentic bamboo-and-timber Chang Ghar stilt home, minutes away from historic Satras."
  },
  {
    id: 4,
    title: "Kaziranga Nature Retreat",
    location: "Kaziranga, Assam",
    destination: "Kaziranga",
    type: "Farm Stay",
    rooms: 3,
    guests: 6,
    bathrooms: 3,
    tag: "Nature View",
    price: 5200,
    rating: 4.8,
    reviews: 71,
    image: "assets/images/stay-kaziranga.jpg",
    gallery: [
      "assets/images/stay-kaziranga.jpg",
      "assets/images/hero-assam.jpg",
      "assets/images/stay-teagarden.jpg",
      "assets/images/stay-majuli.jpg",
      "assets/images/stay-brahmaputra.jpg"
    ],
    amenities: ["Wi-Fi", "Air Conditioning", "Parking", "Safari Desk", "Bonfire"],
    description: "Nestled beside tall elephant grass near Kaziranga National Park, our eco-retreat offers serene thatched cottages and curated jeep safaris."
  },
  {
    id: 5,
    title: "Haflong Misty Hills Villa",
    location: "Haflong, Assam",
    destination: "Haflong",
    type: "Villa",
    rooms: 4,
    guests: 8,
    bathrooms: 4,
    tag: "Hill View",
    price: 4600,
    rating: 4.9,
    reviews: 42,
    image: "assets/images/hero-assam.jpg",
    gallery: [
      "assets/images/hero-assam.jpg",
      "assets/images/stay-teagarden.jpg",
      "assets/images/stay-brahmaputra.jpg",
      "assets/images/stay-majuli.jpg",
      "assets/images/stay-kaziranga.jpg"
    ],
    amenities: ["Wi-Fi", "Kitchen", "Parking", "Pet Friendly", "Fireplace"],
    description: "Overlooking Assam's only hill station, enjoy cool mountain breezes, panoramic valley views, and cozy evenings by the hearth."
  },
  {
    id: 6,
    title: "Sivasagar Ahom Heritage",
    location: "Sivasagar, Assam",
    destination: "Sivasagar",
    type: "Heritage Stay",
    rooms: 2,
    guests: 4,
    bathrooms: 2,
    tag: "Heritage",
    price: 3200,
    rating: 4.6,
    reviews: 38,
    image: "assets/images/stay-teagarden.jpg",
    gallery: [
      "assets/images/stay-teagarden.jpg",
      "assets/images/stay-majuli.jpg",
      "assets/images/hero-assam.jpg",
      "assets/images/stay-brahmaputra.jpg",
      "assets/images/stay-kaziranga.jpg"
    ],
    amenities: ["Wi-Fi", "Air Conditioning", "Parking", "Guided Walks"],
    description: "Stay in a restored Assamese courtyard home near Rang Ghar and Talatal Ghar, rich with Ahom history and warm hospitality."
  }
];

const EXPERIENCES = [
  {
    title: "Tea Garden Trails",
    image: "assets/images/stay-teagarden.jpg",
    duration: "2:15",
    summary: "Walk through century-old emerald tea estates at dawn, learn plucking with local artisans, and taste single-origin Assam orthodox tea."
  },
  {
    title: "Wildlife Safari",
    image: "assets/images/stay-kaziranga.jpg",
    duration: "3:10",
    summary: "Spot the iconic one-horned rhinoceros, wild elephants, and vibrant birdlife on guided morning safaris in Kaziranga."
  },
  {
    title: "Village Life",
    image: "assets/images/stay-majuli.jpg",
    duration: "2:45",
    summary: "Spend a day in a traditional Mising or Assamese village—try handloom weaving, pottery, and authentic bamboo-cooked delicacies."
  },
  {
    title: "Cultural Experiences",
    image: "assets/images/hero-assam.jpg",
    duration: "1:55",
    summary: "Experience Bihu folk music, Sattriya dance performances, and mask-making traditions in Majuli's historic monasteries."
  },
  {
    title: "River & Island Stays",
    image: "assets/images/stay-brahmaputra.jpg",
    duration: "2:30",
    summary: "Sail across the mighty Brahmaputra at sunset, spot river dolphins, and unwind on tranquil riverfront decks."
  }
];
