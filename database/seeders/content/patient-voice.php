<?php

// Patient-voice symptom lists ("Are you experiencing any of these symptoms?"), applied by DatabaseSeeder over the base content.

return array (
  'heading' => 'Are you experiencing any of these symptoms?',
  'procedures' => 
  array (
    'knee-replacement' => 
    array (
      0 => 'The knee pain wakes you at night, or you can only walk for a few minutes before you have to stop',
      1 => 'Stairs, sitting on the floor or getting up after sajda have become a real struggle',
      2 => 'You\'ve been told it\'s "bone on bone", "wear and tear" or that the "grease" in your knee has run out',
      3 => 'Your legs are getting more bowed or knock-kneed, and tablets, physio or injections no longer help much',
    ),
    'hip-replacement' => 
    array (
      0 => 'A deep ache in your groin, buttock or thigh that stops you from walking far or keeps you awake',
      1 => 'Putting on socks and shoes, or sitting cross-legged, has become difficult',
      2 => 'You\'ve started to limp, and people have noticed',
      3 => 'You\'ve been told you have AVN (loss of blood supply to the hip bone), or you\'ve had a hip fracture',
    ),
    'revision-joint-replacement' => 
    array (
      0 => 'You had a knee or hip replacement, but the pain, swelling or stiffness has come back, or never went away',
      1 => 'The joint feels loose or wobbly, or it gives way under you',
      2 => 'The area is warm, red or leaking fluid, or you\'ve had a fever since the operation',
      3 => 'You\'ve been told the implant is worn out or has loosened, or the bone around it has broken',
    ),
    'arthroscopy-and-sports-injury-surgery' => 
    array (
      0 => 'You twisted your knee, felt a "pop", and it swelled up soon after',
      1 => 'The knee locks, catches or clicks, or gives way when you turn',
      2 => 'Your shoulder has slipped out of place, or it hurts to lift your arm above your head',
      3 => 'You don\'t trust your knee anymore, and you want to get back to sport safely',
    ),
  ),
  'general' => 
  array (
    0 => 'You\'ve broken a bone, or been hurt in a fall or road accident',
    1 => 'A joint has suddenly become hot, swollen and very painful, especially with a fever',
    2 => 'Your child limps, or your baby\'s hips were flagged at a checkup',
    3 => 'You\'ve had bone or joint pain for a while and aren\'t sure which doctor to see',
  ),
);
