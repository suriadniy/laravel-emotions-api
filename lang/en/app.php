<?php

return [
    'emotions' => [
        'created_successfully' => 'Emotion created successfully!',
        'updated_successfully' => 'Emotion updated successfully!',
        'deleted_successfully' => 'Emotion deleted successfully!',
        'create' => [
            'future_date_not_allowed' => 'You can not create emotion for future days!',
            'date_already_taken'      => 'You have already created an emotion for this day!',
        ],
        'update' => [
            'emotion_edit_time_restricted' => 'You can edit emotion only for today and yesterday!',
            'emotion_not_found'            => 'Emotion does not exist!',
        ],
        'delete' => [
            'emotion_edit_time_restricted' => 'You can delete emotion only for today and yesterday!',
            'emotion_not_found'            => 'Emotion does not exist!',
        ],
    ],
];
