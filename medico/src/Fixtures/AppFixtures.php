<?php

namespace App\Fixtures;

use App\Entity\Consultation;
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

        for ($k=0;$k<50;$k++){
            $consult = new Consultation();
            $consult->setAge($builder->numberBetween(1,100));
            $consult->setDescription($builder->randomElement($motifsConsultation));
            $consult->setDate($builder->dateTime());
            $consult->setMedecin($medecin);
            $consult->setPatient($builder->randomElement($listPatients));
            $manager->persist($consult);
        }

        

        

        






        $manager->flush();
    }}