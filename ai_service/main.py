from fastapi import FastAPI, File, UploadFile
import uvicorn
import tensorflow as tf # or torch
import numpy as np
from PIL import Image
import io

app = FastAPI()

# 1. Load your Kaggle Model
model = tf.keras.mofrom fastapi import FastAPI, File, UploadFile
import uvicorn
import tensorflow as tf
import numpy as np
from PIL import Image
import io

app = FastAPI()

# This downloads a professional model automatically (MobileNetV2)
# It is trained on the 'ImageNet' dataset
model = tf.keras.applications.MobileNetV2(weights='imagenet')

@app.post("/predict")
async def predict(file: UploadFile = File(...)):
    # 1. Read and resize image to 224x224 (required by MobileNetV2)
    image_data = await file.read()
    image = Image.open(io.BytesIO(image_data)).resize((224, 224))

    # 2. Convert to array and preprocess
    img_array = tf.keras.preprocessing.image.img_to_array(image)
    img_array = np.expand_dims(img_array, axis=0)
    img_array = tf.keras.applications.mobilenet_v2.preprocess_input(img_array)

    # 3. Predict
    predictions = model.predict(img_array)

    # 4. Decode the result into human words (e.g., 'daisy', 'corn', 'slug')
    decoded = tf.keras.applications.mobilenet_v2.decode_predictions(predictions, top=1)[0][0]

    return {
        "label": decoded[1], # The name of the object
        "confidence": float(decoded[2]) # The accuracy percentage
    }

if __name__ == "__main__":
    uvicorn.run(app, host="127.0.0.1", port=8000)dels.load_model('your_model_from_kaggle.h5')
class_names = ['Aloe Vera', 'Cactus', 'Tomato'] # Your labels

@app.post("/predict")
async def predict(file: UploadFile = File(...)):
    # 2. Read and Preprocess the image
    image_data = await file.read()
    image = Image.open(io.BytesIO(image_data)).resize((224, 224))
    img_array = np.expand_dims(tf.keras.preprocessing.image.img_to_array(image), 0)

    # 3. Make Prediction
    predictions = model.predict(img_array)
    score = tf.nn.softmax(predictions[0])

    return {
        "label": class_names[np.argmax(score)],
        "confidence": float(np.max(score))
    }

if __name__ == "__main__":
    uvicorn.run(app, host="0.0.0.0", port=8001)
