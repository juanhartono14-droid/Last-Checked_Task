import google.generativeai as genai

# ambil model
genai.GenerativeModel("gemini-3-flash-preview")

# menggunakan key API sendiri
genai.configure(api_key="AIzaSyA2eI0HMLD_6LIP-iD4KgZpWnHuZ6oHoOo")

# pertanyaan
ask = input("Mau Tanya Apa? ")

# mengolah isi dari pertanyaan
response = model.generate_content(ask)

# output
print(response.text)
