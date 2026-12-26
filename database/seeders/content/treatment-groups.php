<?php

// Treatment groups shown on a category page. Headings and treatments supplied by the client (2026-12-16);
// the one-line explanations are pending Dr. Zohaib's medical review. Format: see Text::textToGroups().
return [
    'joint-replacement' => <<<'TXT'
# Advanced Joint Replacement | knee | For a joint worn out by arthritis or injury, when other treatment no longer helps.
Total & partial knee replacement | A partial replacement renews only the worn part of the knee. A total replacement renews all the worn surfaces. | joint-replacement/knee-replacement#knee | knee
Total hip replacement | The worn ball and socket of the hip are replaced with an artificial joint. | joint-replacement/hip-replacement | hip
Shoulder replacement | For a badly worn or damaged shoulder, when pain makes it hard to lift your arm or sleep. | joint-replacement/knee-replacement#shoulder | bone
Robotic-assisted joint replacement | The robotic system helps plan the operation around your own anatomy. Dr. Zohaib performs the surgery. | | robot
# Revision Joint Replacement | revision | For a knee or hip that was replaced before and is now painful, loose or infected.
Revision hip & knee replacement | The loose, worn or infected parts are taken out and replaced with new ones. | joint-replacement/revision-joint-replacement | revision
Failed replacements | Not every painful replacement needs another operation. Tests come first, to find out what went wrong. | joint-replacement/revision-joint-replacement#careful-diagnosis-first | shield
Complex joint reconstruction | When bone has been lost, the joint is rebuilt with special implants made for revision surgery. | joint-replacement/revision-joint-replacement#complex-reconstruction | bone
TXT,

    'sports-injuries' => <<<'TXT'
# Sports Surgery & Arthroscopy | sports | For torn ligaments, a damaged meniscus or an unstable shoulder, when rest and physiotherapy are not enough.
Knee & shoulder arthroscopy | Keyhole surgery: a small camera and fine instruments are used through tiny cuts. | sports-injuries/arthroscopy-and-sports-injury-surgery | video
ACL/PCL reconstruction | A torn main ligament inside the knee is rebuilt with a tendon graft, to make the knee stable again. | sports-injuries/arthroscopy-and-sports-injury-surgery#acl-reconstruction | knee
Meniscus repair | The meniscus is the cushion inside your knee. When it tears, it is stitched where possible rather than removed. | sports-injuries/arthroscopy-and-sports-injury-surgery#meniscus-cartilage-surgery | heart
Multiligament reconstruction | For serious knee injuries where more than one ligament is torn. | | revision
Rotator cuff repair | Torn shoulder tendons are fixed back to the bone, to help you lift your arm again. | sports-injuries/arthroscopy-and-sports-injury-surgery#shoulder-arthroscopy | bone
Shoulder stabilization | For a shoulder that keeps slipping out of its joint. | sports-injuries/arthroscopy-and-sports-injury-surgery#shoulder-arthroscopy | shield
TXT,

    'joint-preservation' => <<<'TXT'
# Ways to save your natural joint | shield | These treatments aim to ease pain and delay or avoid a joint replacement in suitable patients.
High tibial & distal femoral osteotomy | The shin bone or thigh bone is realigned, to take weight off the worn side of the knee. | | bone
Cartilage & meniscus preservation | Damaged cartilage or a torn meniscus is repaired where possible, to protect the rest of the knee. | sports-injuries/arthroscopy-and-sports-injury-surgery#meniscus-cartilage-surgery | knee
Hip preservation | Treats the cause of hip pain early, to help you keep your own hip for longer. | | hip
Core decompression | For early AVN of the hip. A small channel is made in the bone to relieve the pressure inside it. | | plus
Selected orthobiologics | PRP, prepared from your own blood, and joint injections, for patients who are likely to benefit. | | heart
TXT,

    'general-orthopedics' => <<<'TXT'
# Bone & Joint Infections | shield | If a joint is hot, swollen and very painful, especially with a fever, go to the emergency department right away.
Septic knee | An infection inside the knee joint. It needs prompt treatment, which may include antibiotics and cleaning out the joint. | | knee
Native joint infection | An infection in your own natural joint, such as the hip, knee or shoulder. | | bone
Periprosthetic joint infection | An infection around an earlier joint replacement. It may need antibiotics, surgery or both. | joint-replacement/revision-joint-replacement#single-or-two-stage-revision | revision
Osteomyelitis | An infection inside the bone itself. Tests show how far it has spread and guide the treatment. | | file
# Trauma & General Orthopedics | bone | For broken bones, hip problems in children, and bone or joint pain that needs an answer.
Complex fractures | For bones broken in several places, out of position, or broken into a joint. | | bone
Pediatric hip disorders (DDH) | DDH means a baby's hip joint hasn't formed properly. It is easier to treat when found early. | | hip
Deformity correction | For bones or joints that are bent, uneven or healed in the wrong position. | | revision
General orthopedic conditions | Help with everyday bone, joint and muscle pain, often without surgery. | | stethoscope
TXT,
];
