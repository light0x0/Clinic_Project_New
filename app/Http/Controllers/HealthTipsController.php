<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HealthTipsController extends Controller
{
    /**
     * Display the health tips page for patients.
     */
    public function index()
    {
        $articles = [
            [
                'id' => 1,
                'title' => 'Preparing for a Medical Appointment',
                'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                'color' => 'blue',
                'introduction' => 'Getting the most out of your doctor visit starts with good preparation. A well-prepared appointment helps your doctor understand your concerns better and saves valuable time for both of you.',
                'tips' => [
                    'Write down all your symptoms, when they started, and what makes them better or worse',
                    'Bring a complete list of all medications, vitamins, and supplements you take',
                    'Prepare a list of questions you want to ask your doctor',
                    'Bring your insurance card, ID, and any previous test results',
                    'Consider bringing a family member or friend for support and to help remember information'
                ]
            ],
            [
                'id' => 2,
                'title' => 'Healthy Eating Tips for Daily Life',
                'icon' => 'M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z',
                'color' => 'green',
                'introduction' => 'Eating well doesn\'t have to be complicated or expensive. Small, consistent changes to your daily eating habits can make a big difference in how you feel and your overall health.',
                'tips' => [
                    'Fill half your plate with colorful vegetables and fruits at each meal',
                    'Choose whole grains like brown rice, whole wheat bread, and oatmeal over refined grains',
                    'Drink plenty of water throughout the day - aim for 8 glasses',
                    'Plan and prepare meals ahead of time to avoid unhealthy last-minute choices',
                    'Practice portion control by using smaller plates and eating slowly'
                ]
            ],
            [
                'id' => 3,
                'title' => 'Common Mistakes When Taking Medication',
                'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 7.172V5L8 4z',
                'color' => 'red',
                'introduction' => 'Taking medication correctly is crucial for your treatment to work effectively. Many people make simple mistakes that can reduce the effectiveness of their medication or cause unwanted side effects.',
                'tips' => [
                    'Never stop taking prescribed medication early, even if you feel better',
                    'Take medications at the same time each day to maintain consistent levels in your body',
                    'Don\'t mix medications with alcohol unless your doctor says it\'s safe',
                    'Always read the label and follow dosage instructions exactly as prescribed',
                    'Store medications in a cool, dry place away from direct sunlight and out of reach of children'
                ]
            ],
            [
                'id' => 4,
                'title' => 'Recovery Tips After Minor Surgery',
                'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
                'color' => 'purple',
                'introduction' => 'Proper recovery after minor surgery is essential for healing and preventing complications. Following these simple guidelines will help you get back to your normal activities safely and quickly.',
                'tips' => [
                    'Follow all post-surgery instructions from your doctor, including wound care and activity restrictions',
                    'Get plenty of rest and sleep to help your body heal faster',
                    'Eat nutritious foods rich in protein, vitamins, and minerals to support healing',
                    'Watch for signs of infection like increased redness, swelling, warmth, or unusual discharge',
                    'Attend all follow-up appointments and don\'t hesitate to call if you have concerns'
                ]
            ],
            [
                'id' => 5,
                'title' => 'Preventing Seasonal Illnesses',
                'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z',
                'color' => 'yellow',
                'introduction' => 'Seasonal illnesses like colds and flu are common, but many can be prevented with simple daily habits. Building strong immunity and practicing good hygiene are your best defenses.',
                'tips' => [
                    'Wash your hands frequently with soap and water for at least 20 seconds',
                    'Get your annual flu vaccine and stay up to date with other recommended vaccinations',
                    'Maintain a healthy diet rich in fruits and vegetables to boost your immune system',
                    'Get adequate sleep (7-9 hours per night) to keep your immune system strong',
                    'Avoid close contact with people who are sick and stay home when you\'re not feeling well'
                ]
            ],
            [
                'id' => 6,
                'title' => 'Managing Stress and Improving Sleep',
                'icon' => 'M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z',
                'color' => 'indigo',
                'introduction' => 'Good sleep and stress management are fundamental to your physical and mental health. These simple strategies can help you feel more rested and better able to handle daily challenges.',
                'tips' => [
                    'Create a consistent bedtime routine and go to bed at the same time each night',
                    'Keep your bedroom cool, dark, and quiet for better sleep quality',
                    'Practice deep breathing exercises or meditation for 10-15 minutes daily',
                    'Limit screen time at least one hour before bedtime',
                    'Exercise regularly, but not too close to bedtime, to reduce stress and improve sleep'
                ]
            ]
        ];

        return view('patient.health-tips', compact('articles'));
    }
}
