<?php

namespace Database\Seeders;

use App\Models\ChiefComplaint;
use Illuminate\Database\Seeder;

class ChiefComplaintSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $complaints = [
            // Respiratory
            ['complaint' => 'Fever', 'description' => 'Elevated body temperature', 'category' => 'General', 'is_common' => true],
            ['complaint' => 'Cough', 'description' => 'Persistent coughing', 'category' => 'Respiratory', 'is_common' => true],
            ['complaint' => 'Colds/Runny Nose', 'description' => 'Nasal congestion or discharge', 'category' => 'Respiratory', 'is_common' => true],
            ['complaint' => 'Difficulty Breathing', 'description' => 'Shortness of breath or labored breathing', 'category' => 'Respiratory', 'is_common' => true],
            ['complaint' => 'Sore Throat', 'description' => 'Pain or discomfort in throat', 'category' => 'Respiratory', 'is_common' => true],
            ['complaint' => 'Wheezing', 'description' => 'Whistling sound when breathing', 'category' => 'Respiratory', 'is_common' => true],

            // Gastrointestinal
            ['complaint' => 'Vomiting', 'description' => 'Throwing up', 'category' => 'Gastrointestinal', 'is_common' => true],
            ['complaint' => 'Diarrhea', 'description' => 'Loose or watery stools', 'category' => 'Gastrointestinal', 'is_common' => true],
            ['complaint' => 'Abdominal Pain', 'description' => 'Stomach ache or cramping', 'category' => 'Gastrointestinal', 'is_common' => true],
            ['complaint' => 'Constipation', 'description' => 'Difficulty passing stools', 'category' => 'Gastrointestinal', 'is_common' => true],
            ['complaint' => 'Poor Appetite', 'description' => 'Reduced food intake', 'category' => 'Gastrointestinal', 'is_common' => true],
            ['complaint' => 'Nausea', 'description' => 'Feeling sick to stomach', 'category' => 'Gastrointestinal', 'is_common' => true],

            // Dermatological
            ['complaint' => 'Rash', 'description' => 'Skin eruption or changes', 'category' => 'Dermatological', 'is_common' => true],
            ['complaint' => 'Skin Infection', 'description' => 'Infected wound or skin area', 'category' => 'Dermatological', 'is_common' => true],
            ['complaint' => 'Itching', 'description' => 'Pruritus or urge to scratch', 'category' => 'Dermatological', 'is_common' => true],
            ['complaint' => 'Diaper Rash', 'description' => 'Irritation in diaper area', 'category' => 'Dermatological', 'is_common' => true],

            // ENT
            ['complaint' => 'Ear Pain', 'description' => 'Otalgia or ear discomfort', 'category' => 'ENT', 'is_common' => true],
            ['complaint' => 'Ear Discharge', 'description' => 'Fluid draining from ear', 'category' => 'ENT', 'is_common' => true],
            ['complaint' => 'Hearing Problems', 'description' => 'Reduced hearing or deafness', 'category' => 'ENT', 'is_common' => false],
            ['complaint' => 'Nosebleed', 'description' => 'Epistaxis', 'category' => 'ENT', 'is_common' => true],

            // Ophthalmologic
            ['complaint' => 'Eye Redness', 'description' => 'Red or pink eyes', 'category' => 'Ophthalmologic', 'is_common' => true],
            ['complaint' => 'Eye Discharge', 'description' => 'Pus or fluid from eyes', 'category' => 'Ophthalmologic', 'is_common' => true],
            ['complaint' => 'Eye Pain', 'description' => 'Discomfort in or around eye', 'category' => 'Ophthalmologic', 'is_common' => false],

            // Neurological
            ['complaint' => 'Headache', 'description' => 'Head pain', 'category' => 'Neurological', 'is_common' => true],
            ['complaint' => 'Seizures', 'description' => 'Convulsions or fits', 'category' => 'Neurological', 'is_common' => false],
            ['complaint' => 'Dizziness', 'description' => 'Feeling lightheaded or unsteady', 'category' => 'Neurological', 'is_common' => false],

            // Injury/Trauma
            ['complaint' => 'Fall/Injury', 'description' => 'Trauma from accident or fall', 'category' => 'Injury', 'is_common' => true],
            ['complaint' => 'Wound/Laceration', 'description' => 'Cut or open wound', 'category' => 'Injury', 'is_common' => true],
            ['complaint' => 'Bruising', 'description' => 'Contusion or ecchymosis', 'category' => 'Injury', 'is_common' => true],
            ['complaint' => 'Burn', 'description' => 'Thermal injury', 'category' => 'Injury', 'is_common' => false],

            // Allergic
            ['complaint' => 'Allergic Reaction', 'description' => 'Hypersensitivity response', 'category' => 'Allergic', 'is_common' => true],
            ['complaint' => 'Hives', 'description' => 'Urticaria or welts', 'category' => 'Allergic', 'is_common' => true],
            ['complaint' => 'Swelling', 'description' => 'Edema or puffiness', 'category' => 'Allergic', 'is_common' => true],

            // Developmental/Behavioral
            ['complaint' => 'Developmental Delay', 'description' => 'Not meeting milestones', 'category' => 'Developmental', 'is_common' => false],
            ['complaint' => 'Behavioral Problems', 'description' => 'Concerning behavior patterns', 'category' => 'Developmental', 'is_common' => false],
            ['complaint' => 'Sleep Problems', 'description' => 'Difficulty sleeping', 'category' => 'General', 'is_common' => true],

            // Preventive
            ['complaint' => 'Well Child Checkup', 'description' => 'Routine health examination', 'category' => 'Preventive', 'is_common' => true],
            ['complaint' => 'Vaccination', 'description' => 'Immunization visit', 'category' => 'Preventive', 'is_common' => true],
            ['complaint' => 'Follow-up Visit', 'description' => 'Return visit for previous condition', 'category' => 'Preventive', 'is_common' => true],

            // Other Common
            ['complaint' => 'Fatigue/Weakness', 'description' => 'Lack of energy or strength', 'category' => 'General', 'is_common' => true],
            ['complaint' => 'Irritability', 'description' => 'Fussiness or crying', 'category' => 'General', 'is_common' => true],
            ['complaint' => 'Poor Weight Gain', 'description' => 'Inadequate growth', 'category' => 'Nutritional', 'is_common' => true],
            ['complaint' => 'Dehydration', 'description' => 'Fluid deficit', 'category' => 'General', 'is_common' => true],
            ['complaint' => 'Urinary Problems', 'description' => 'Painful urination or frequency', 'category' => 'Urologic', 'is_common' => true],
        ];

        foreach ($complaints as $complaint) {
            ChiefComplaint::create($complaint);
        }
    }
}
