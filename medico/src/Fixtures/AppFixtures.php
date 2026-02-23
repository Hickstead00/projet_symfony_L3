<?php

namespace App\Fixtures;

use App\Entity\Consultation;
use App\Entity\ItemMarcheNoir;
use App\Entity\Traitement;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;
    public function __construct(UserPasswordHasherInterface $passwordHasher){
        $this->passwordHasher = $passwordHasher;
    }
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        $builder = Factory::create('fr_FR');
        $motifsConsultation = [
    "Consultation pour grippe saisonnière",
    "Consultation pour gastro-entérite virale",
    "Consultation pour angine bactérienne",
    "Consultation pour bronchite aiguë",
    "Consultation pour Covid-19",
    "Consultation pour otite moyenne",
    "Consultation pour rhume des foins",
    "Consultation pour varicelle",
    "Consultation pour laryngite",
    "Consultation pour sinusite chronique",
    "Consultation pour pneumonie",
    "Consultation pour asthme sévère",
    "Consultation pour diabète de type 2",
    "Consultation pour hypertension artérielle",
    "Consultation pour hypercholestérolémie",
    "Consultation pour insuffisance cardiaque",
    "Consultation pour migraine ophtalmique",
    "Consultation pour épilepsie",
    "Consultation pour hypothyroïdie",
    "Consultation pour anémie ferriprive",
    "Consultation pour eczéma atopique",
    "Consultation pour psoriasis",
    "Consultation pour urticaire géante",
    "Consultation pour zona intercostal",
    "Consultation pour acné sévère",
    "Consultation pour mycose cutanée",
    "Consultation pour lumbago aigu",
    "Consultation pour sciatique paralysante",
    "Consultation pour tendinite du poignet",
    "Consultation pour entorse de la cheville",
    "Consultation pour suspicion de fracture",
    "Consultation pour arthrose du genou",
    "Consultation pour hernie discale",
    "Consultation pour ostéoporose",
    "Consultation pour reflux gastro-œsophagien",
    "Consultation pour ulcère gastrique",
    "Consultation pour syndrome du côlon irritable",
    "Consultation pour suspicion d'appendicite",
    "Consultation pour colique néphrétique",
    "Consultation pour cystite aiguë",
    "Consultation pour conjonctivite purulente",
    "Consultation pour glaucome",
    "Consultation pour début de cataracte",
    "Consultation pour acouphènes persistants",
    "Consultation pour état dépressif",
    "Consultation pour syndrome d'épuisement professionnel (burn-out)",
    "Consultation pour troubles anxieux généralisés",
    "Consultation pour insomnie chronique",
    "Consultation pour allergie aux pollens",
    "Consultation pour crise de goutte"];
    $listPatients= [];

        $admin = new User();
        $admin->setEmail('admin@gmail.com');
        $admin->setPassword($this->passwordHasher->hashPassword($admin,'admin123'));
        $admin->setSsn("100000000000000");
        $admin->setPrenom("admin");
        $admin->setNom("admin");
        $admin->setRoles(['ROLE_ADMIN']);
        $manager->persist($admin);


        $medecin =new User();
        $medecin->setEmail('medecin@gmail.com');
        $medecin->setPassword($this->passwordHasher->hashPassword($medecin,'medecin123'));
        $medecin->setSsn("100000000000001");
        $medecin->setPrenom("docteur");
        $medecin->setNom("House");
        $medecin->setRoles(['ROLE_MEDECIN']);
        $manager->persist($medecin);

        $medecin2 = new User();
        $medecin2->setEmail('medecin2@gmail.com');
        $medecin2->setPassword($this->passwordHasher->hashPassword($medecin2, 'medecin123'));
        $medecin2->setSsn('100000000000002');
        $medecin2->setPrenom('Meredith');
        $medecin2->setNom('Grey');
        $medecin2->setGenre('F');
        $medecin2->setRoles(['ROLE_MEDECIN']);
        $manager->persist($medecin2);

        $patient1 = new User();
        $patient1->setEmail('loulergue@gmail.com');
        $patient1->setPassword($this->passwordHasher->hashPassword($patient1, 'loulergue123'));
        $patient1->setSsn('111111111111111');
        $patient1->setPrenom('Frédéric');
        $patient1->setNom('Loulergue');
        $patient1->setGenre('M');
        $patient1->setRoles(['ROLE_PATIENT']);
        $manager->persist($patient1);

        $consult1 = new Consultation();
        $consult1->setAge(25);
        $consult1->setDescription('Consultation pour un léger stress, thèse à présenter');
        $consult1->setDate(new \DateTime('2000-01-15'));
        $consult1->setMedecin($medecin);
        $consult1->setPatient($patient1);
        $manager->persist($consult1);

        $consult2 = new Consultation();
        $consult2->setAge(45);
        $consult2->setDescription('Consultation pour migraines, trop de copies à corriger');
        $consult2->setDate(new \DateTime('2025-06-01'));
        $consult2->setMedecin($medecin);
        $consult2->setPatient($patient1);
        $manager->persist($consult2);

        $consult3 = new Consultation();
        $consult3->setAge(45);
        $consult3->setDescription('Consultation pour épuisement magique après avoir crié "YOU SHALL NOT PASS" sur des étudiants en retard');
        $consult3->setDate(new \DateTime('2026-01-10'));
        $consult3->setMedecin($medecin2);
        $consult3->setPatient($patient1);
        $manager->persist($consult3);

        $consult4 = new Consultation();
        $consult4->setAge(30);
        $consult4->setDescription("Consultation pour tendinite au bras à la main suite à l'écriture d'un roman" );
        $consult4->setDate(new \DateTime('2020-06-15'));
        $consult4->setMedecin($medecin2);
        $consult4->setPatient($patient1);
        $manager->persist($consult4);

        $traitementTermine1 = new Traitement();
        $traitementTermine1->setMedicament('Anti stress');
        $traitementTermine1->setQuantite(3);
        $traitementTermine1->setContenant('Flacon');
        $traitementTermine1->setDuree(2);
        $traitementTermine1->setDosage(50);
        $traitementTermine1->setInstructionsPosologie('3 gouttes avant chaque réunion avec le directeur de thèse');
        $traitementTermine1->setConsultation($consult1);
        $manager->persist($traitementTermine1);

        $traitementEnCours1 = new Traitement();
        $traitementEnCours1->setMedicament('Doliprane');
        $traitementEnCours1->setQuantite(5);
        $traitementEnCours1->setContenant('Boîte');
        $traitementEnCours1->setDuree(6);
        $traitementEnCours1->setDosage(1000);
        $traitementEnCours1->setInstructionsPosologie('1 comprimé par paquet de 10 copies corrigées');
        $traitementEnCours1->setConsultation($consult2);
        $manager->persist($traitementEnCours1);

        $traitementEnCours2 = new Traitement();
        $traitementEnCours2->setMedicament('Élixir de patience infinie');
        $traitementEnCours2->setQuantite(1);
        $traitementEnCours2->setContenant('Flacon');
        $traitementEnCours2->setDuree(12);
        $traitementEnCours2->setDosage(10);
        $traitementEnCours2->setInstructionsPosologie('5 gouttes avant chaque CM');
        $traitementEnCours2->setConsultation($consult2);
        $manager->persist($traitementEnCours2);

        $traitementEnCours3 = new Traitement();
        $traitementEnCours3->setMedicament('Pastilles de la Lorien');
        $traitementEnCours3->setQuantite(2);
        $traitementEnCours3->setContenant('Boîte');
        $traitementEnCours3->setDuree(3);
        $traitementEnCours3->setDosage(1);
        $traitementEnCours3->setInstructionsPosologie('Laisser fondre sous la langue en murmurant des incantations elfiques');
        $traitementEnCours3->setConsultation($consult3);
        $manager->persist($traitementEnCours3);

        $traitementTermine2 = new Traitement();
        $traitementTermine2->setMedicament('Baume du tigre');
        $traitementTermine2->setQuantite(1);
        $traitementTermine2->setContenant('Tube');
        $traitementTermine2->setDuree(1);
        $traitementTermine2->setDosage(1);
        $traitementTermine2->setInstructionsPosologie('Appliquer généreusement');
        $traitementTermine2->setConsultation($consult4);
        $manager->persist($traitementTermine2);

        $traitement1 = new Traitement();
        $traitement1->setMedicament('Doliprane');
        $traitement1->setQuantite(1);
        $traitement1->setContenant('Boîte');
        $traitement1->setDuree(1);
        $traitement1->setDosage(1000);
        $traitement1->setInstructionsPosologie('1 comprimé matin et soir');
        $traitement1->setConsultation($consult2);
        $manager->persist($traitement1);

        $traitement2 = new Traitement();
        $traitement2->setMedicament('Ibuprofène');
        $traitement2->setQuantite(2);
        $traitement2->setContenant('Boîte');
        $traitement2->setDuree(2);
        $traitement2->setDosage(400);
        $traitement2->setInstructionsPosologie('1 comprimé toutes les 6 heures si douleur');
        $traitement2->setConsultation($consult2);
        $manager->persist($traitement2);

        $traitement3 = new Traitement();
        $traitement3->setMedicament('Magnésium');
        $traitement3->setQuantite(1);
        $traitement3->setContenant('Boîte');
        $traitement3->setDuree(3);
        $traitement3->setDosage(300);
        $traitement3->setInstructionsPosologie('1 comprimé le matin au petit-déjeuner');
        $traitement3->setConsultation($consult2);
        $manager->persist($traitement3);

        $traitement4 = new Traitement();
        $traitement4->setMedicament('Vitamine D');
        $traitement4->setQuantite(1);
        $traitement4->setContenant('Flacon');
        $traitement4->setDuree(12);
        $traitement4->setDosage(1000);
        $traitement4->setInstructionsPosologie('20 gouttes par jour');
        $traitement4->setConsultation($consult2);
        $manager->persist($traitement4);

        $traitement5 = new Traitement();
        $traitement5->setMedicament('Élixir de patience professorale');
        $traitement5->setQuantite(1);
        $traitement5->setContenant('Flacon');
        $traitement5->setDuree(18);
        $traitement5->setDosage(10);
        $traitement5->setInstructionsPosologie('5 gouttes avant chaque correction de copie illisible');
        $traitement5->setConsultation($consult2);
        $manager->persist($traitement5);

        for ($i = 0; $i < 5; $i++) {
            $patient = new User();
            $patient->setEmail('patient' . ($i + 1) . '@gmail.com');
            $patient->setPassword($this->passwordHasher->hashPassword($patient, 'patient123'));
            $patient->setSsn($builder->numerify('1##############'));
            $patient->setPrenom($builder->firstName());
            $patient->setNom($builder->lastName());
            $patient->setRoles(['ROLE_PATIENT']);
            $listPatients[]=$patient;
            $manager->persist($patient);
        }

        $listMedecin = [$medecin, $medecin2];
        $medicaments = ['Doliprane', 'Ibuprofène', 'Amoxicilline', 'Oméprazole', 'Paracétamol', 'Aspirine', 'Vitamine C', 'Magnésium'];
        $contenants = ['Boîte', 'Flacon', 'Tube', 'Bouteille'];

        for ($k = 0; $k < 50; $k++) {
            $consult = new Consultation();
            $consult->setAge($builder->numberBetween(1, 100));
            $consult->setDescription($builder->randomElement($motifsConsultation));
            $consult->setDate($builder->dateTimeBetween('-5 years', 'now'));
            $consult->setMedecin($builder->randomElement($listMedecin));
            $consult->setPatient($builder->randomElement($listPatients));
            $manager->persist($consult);

            $nbTraitements = $builder->numberBetween(10, 15);
            for ($t = 0; $t < $nbTraitements; $t++) {
                $traitement = new Traitement();
                $traitement->setMedicament($builder->randomElement($medicaments));
                $traitement->setQuantite($builder->numberBetween(1, 5));
                $traitement->setContenant($builder->randomElement($contenants));
                $traitement->setDuree($builder->numberBetween(1, 24));
                $traitement->setDosage($builder->randomElement([100, 250, 500, 1000]));
                $traitement->setInstructionsPosologie($builder->sentence(8));
                $traitement->setConsultation($consult);
                $manager->persist($traitement);
            }
        }

        $itemsData = [
            [
                'nom' => 'Tramadol',
                'prix' => 0.00003450,
                'description' => 'Pour les patients avec des gros bobos à la tête',
                'imageName' => 'tramadol.png',
            ],
            [
                'nom' => 'Frontline',
                'prix' => 0.00018950,
                'description' => 'Très utile contre les moustiques (très très efficace)',
                'imageName' => 'frontline.png',
            ],
            [
                'nom' => "Potion d'immortalité",
                'prix' => 8.01908000,
                'description' => "Elixir provenant de Transylvanie, effet permenant. ! Attention Usage unique !",
                'imageName' => 'potion_rouge.png',
            ],
            [
                'nom' => 'Xanax',
                'prix' => 0.00000100,
                'description' => "XANAX est utilisé chez l'adulte dans le traitement des manifestations anxieuses sévères, handicapantes ou exposant l'individu à une détresse extrême.",
                'imageName' => 'xanax.png',
            ],
            [
                'nom' => 'Clenbuterol',
                'prix' => 0.00063098,
                'description' => 'Medicamento para caballos, no peligroso',
                'imageName' => 'clembuterol.png',
            ],
            [
                'nom' => "Filtre d'amour",
                'prix' => 3.68604880,
                'description' => "Potion très très puissante, pouvant faire tomber amoureux n'importe quel être vivant. Provenance : Royaume de Maugre",
                'imageName' => 'potion_bleue.png',
            ],
        ];


        foreach ($itemsData as $data) {
            $item = new ItemMarcheNoir();
            $item->setNom($data['nom']);
            $item->setPrix($data['prix']);
            $item->setDescription($data['description']);
            $item->setImageName($data['imageName']);
            $manager->persist($item);
        }

        $manager->flush();
    }}
