<?php

namespace Database\Seeders;

use App\Models\DiagnosisCode;
use Illuminate\Database\Seeder;

class DiagnosisCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $diagnoses = [
            // Respiratory Infections (Most Common in Pediatrics)
            ['icd10_code' => 'J06.9', 'description' => 'Acute upper respiratory infection, unspecified', 'short_description' => 'Upper Respiratory Infection (URI)', 'category' => 'Respiratory', 'is_common' => true],
            ['icd10_code' => 'J00', 'description' => 'Acute nasopharyngitis (common cold)', 'short_description' => 'Common Cold', 'category' => 'Respiratory', 'is_common' => true],
            ['icd10_code' => 'J20.9', 'description' => 'Acute bronchitis, unspecified', 'short_description' => 'Acute Bronchitis', 'category' => 'Respiratory', 'is_common' => true],
            ['icd10_code' => 'J02.9', 'description' => 'Acute pharyngitis, unspecified', 'short_description' => 'Sore Throat/Pharyngitis', 'category' => 'Respiratory', 'is_common' => true],
            ['icd10_code' => 'J03.90', 'description' => 'Acute tonsillitis, unspecified', 'short_description' => 'Tonsillitis', 'category' => 'Respiratory', 'is_common' => true],
            ['icd10_code' => 'J18.9', 'description' => 'Pneumonia, unspecified organism', 'short_description' => 'Pneumonia', 'category' => 'Respiratory', 'is_common' => true],
            ['icd10_code' => 'J05.0', 'description' => 'Acute obstructive laryngitis (croup)', 'short_description' => 'Croup', 'category' => 'Respiratory', 'is_common' => true],
            ['icd10_code' => 'J45.909', 'description' => 'Unspecified asthma, uncomplicated', 'short_description' => 'Asthma', 'category' => 'Respiratory', 'is_common' => true],

            // Gastrointestinal
            ['icd10_code' => 'A09', 'description' => 'Infectious gastroenteritis and colitis, unspecified', 'short_description' => 'Acute Gastroenteritis (AGE)', 'category' => 'Gastrointestinal', 'is_common' => true],
            ['icd10_code' => 'K59.00', 'description' => 'Constipation, unspecified', 'short_description' => 'Constipation', 'category' => 'Gastrointestinal', 'is_common' => true],
            ['icd10_code' => 'R11.10', 'description' => 'Vomiting, unspecified', 'short_description' => 'Vomiting', 'category' => 'Gastrointestinal', 'is_common' => true],
            ['icd10_code' => 'K52.9', 'description' => 'Noninfective gastroenteritis and colitis, unspecified', 'short_description' => 'Gastroenteritis', 'category' => 'Gastrointestinal', 'is_common' => true],
            ['icd10_code' => 'R19.7', 'description' => 'Diarrhea, unspecified', 'short_description' => 'Diarrhea', 'category' => 'Gastrointestinal', 'is_common' => true],
            ['icd10_code' => 'R10.84', 'description' => 'Abdominal pain', 'short_description' => 'Abdominal Pain', 'category' => 'Gastrointestinal', 'is_common' => true],

            // Infectious Diseases
            ['icd10_code' => 'R50.9', 'description' => 'Fever, unspecified', 'short_description' => 'Fever', 'category' => 'Infectious', 'is_common' => true],
            ['icd10_code' => 'B34.9', 'description' => 'Viral infection, unspecified', 'short_description' => 'Viral Infection', 'category' => 'Infectious', 'is_common' => true],
            ['icd10_code' => 'B05.9', 'description' => 'Measles without complication', 'short_description' => 'Measles', 'category' => 'Infectious', 'is_common' => false],
            ['icd10_code' => 'B01.9', 'description' => 'Varicella without complication', 'short_description' => 'Chickenpox', 'category' => 'Infectious', 'is_common' => false],
            ['icd10_code' => 'B08.4', 'description' => 'Enteroviral vesicular stomatitis with exanthem (hand, foot and mouth disease)', 'short_description' => 'Hand, Foot, Mouth Disease', 'category' => 'Infectious', 'is_common' => true],
            ['icd10_code' => 'A37.90', 'description' => 'Whooping cough, unspecified species without pneumonia', 'short_description' => 'Pertussis', 'category' => 'Infectious', 'is_common' => false],

            // Dermatological
            ['icd10_code' => 'L50.9', 'description' => 'Urticaria, unspecified', 'short_description' => 'Urticaria/Hives', 'category' => 'Dermatological', 'is_common' => true],
            ['icd10_code' => 'L21.9', 'description' => 'Seborrheic dermatitis, unspecified', 'short_description' => 'Seborrheic Dermatitis', 'category' => 'Dermatological', 'is_common' => true],
            ['icd10_code' => 'L20.9', 'description' => 'Atopic dermatitis, unspecified', 'short_description' => 'Atopic Dermatitis/Eczema', 'category' => 'Dermatological', 'is_common' => true],
            ['icd10_code' => 'L08.9', 'description' => 'Local infection of skin and subcutaneous tissue, unspecified', 'short_description' => 'Skin Infection', 'category' => 'Dermatological', 'is_common' => true],
            ['icd10_code' => 'B35.9', 'description' => 'Dermatophytosis, unspecified', 'short_description' => 'Fungal Infection', 'category' => 'Dermatological', 'is_common' => true],
            ['icd10_code' => 'R21', 'description' => 'Rash and other nonspecific skin eruption', 'short_description' => 'Rash', 'category' => 'Dermatological', 'is_common' => true],

            // Ear, Nose, Throat
            ['icd10_code' => 'H66.90', 'description' => 'Otitis media, unspecified, unspecified ear', 'short_description' => 'Otitis Media', 'category' => 'ENT', 'is_common' => true],
            ['icd10_code' => 'H60.90', 'description' => 'Otitis externa, unspecified', 'short_description' => 'Otitis Externa', 'category' => 'ENT', 'is_common' => true],
            ['icd10_code' => 'J34.2', 'description' => 'Deviated nasal septum', 'short_description' => 'Deviated Septum', 'category' => 'ENT', 'is_common' => false],
            ['icd10_code' => 'J32.9', 'description' => 'Chronic sinusitis, unspecified', 'short_description' => 'Sinusitis', 'category' => 'ENT', 'is_common' => true],

            // Allergic Conditions
            ['icd10_code' => 'J30.9', 'description' => 'Allergic rhinitis, unspecified', 'short_description' => 'Allergic Rhinitis', 'category' => 'Allergic', 'is_common' => true],
            ['icd10_code' => 'T78.40XA', 'description' => 'Allergy, unspecified, initial encounter', 'short_description' => 'Allergy', 'category' => 'Allergic', 'is_common' => true],
            ['icd10_code' => 'L27.0', 'description' => 'Generalized skin eruption due to drugs and medicaments', 'short_description' => 'Drug Allergy', 'category' => 'Allergic', 'is_common' => false],

            // Nutritional/Growth
            ['icd10_code' => 'E55.9', 'description' => 'Vitamin D deficiency, unspecified', 'short_description' => 'Vitamin D Deficiency', 'category' => 'Nutritional', 'is_common' => true],
            ['icd10_code' => 'E46', 'description' => 'Unspecified protein-energy malnutrition', 'short_description' => 'Malnutrition', 'category' => 'Nutritional', 'is_common' => false],
            ['icd10_code' => 'E66.9', 'description' => 'Obesity, unspecified', 'short_description' => 'Obesity', 'category' => 'Nutritional', 'is_common' => true],
            ['icd10_code' => 'E63.9', 'description' => 'Nutritional deficiency, unspecified', 'short_description' => 'Nutritional Deficiency', 'category' => 'Nutritional', 'is_common' => false],

            // Well Child
            ['icd10_code' => 'Z00.129', 'description' => 'Encounter for routine child health examination without abnormal findings', 'short_description' => 'Well Child Checkup', 'category' => 'Preventive', 'is_common' => true],
            ['icd10_code' => 'Z23', 'description' => 'Encounter for immunization', 'short_description' => 'Immunization', 'category' => 'Preventive', 'is_common' => true],
            ['icd10_code' => 'Z00.121', 'description' => 'Encounter for routine child health examination with abnormal findings', 'short_description' => 'Checkup with Abnormal Findings', 'category' => 'Preventive', 'is_common' => true],

            // Injuries/Trauma
            ['icd10_code' => 'S00.93XA', 'description' => 'Contusion of unspecified part of head, initial encounter', 'short_description' => 'Head Contusion', 'category' => 'Injury', 'is_common' => true],
            ['icd10_code' => 'T14.90XA', 'description' => 'Injury, unspecified, initial encounter', 'short_description' => 'Minor Injury', 'category' => 'Injury', 'is_common' => true],
            ['icd10_code' => 'S61.401A', 'description' => 'Unspecified open wound of right hand, initial encounter', 'short_description' => 'Hand Laceration', 'category' => 'Injury', 'is_common' => false],

            // Other Common Pediatric Conditions
            ['icd10_code' => 'R05', 'description' => 'Cough', 'short_description' => 'Cough', 'category' => 'Symptom', 'is_common' => true],
            ['icd10_code' => 'R51', 'description' => 'Headache', 'short_description' => 'Headache', 'category' => 'Symptom', 'is_common' => true],
            ['icd10_code' => 'H10.9', 'description' => 'Conjunctivitis, unspecified', 'short_description' => 'Conjunctivitis', 'category' => 'Ophthalmologic', 'is_common' => true],
            ['icd10_code' => 'N39.0', 'description' => 'Urinary tract infection, site not specified', 'short_description' => 'Urinary Tract Infection', 'category' => 'Urologic', 'is_common' => true],
            ['icd10_code' => 'R63.30', 'description' => 'Feeding difficulties', 'short_description' => 'Feeding Difficulties', 'category' => 'Nutritional', 'is_common' => true],
        ];

        foreach ($diagnoses as $diagnosis) {
            DiagnosisCode::create($diagnosis);
        }
    }
}
