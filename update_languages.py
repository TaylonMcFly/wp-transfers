import json

# Load the existing languages.json file
with open('/workspace/tay-astra-child/languages.json', 'r', encoding='utf-8') as f:
    data = json.load(f)

# Define the new translation keys to add
new_keys = {
    "contact_info": "Contact Information",
    "select_transport": "Select Transport",
    "booking_details": "Booking Details",
    "price_calculation": "Price Calculation",
    "child_seats": "Child Seats",
    "next": "Next",
    "back": "Back"
}

# Add the new keys to each language
for lang_code, lang_data in data.items():
    for key, value in new_keys.items():
        if key not in lang_data:
            # Create a translated version based on the English value
            if value == "Contact Information":
                if lang_code == "ru":
                    lang_data[key] = "Контактная информация"
                elif lang_code == "fr":
                    lang_data[key] = "Informations de contact"
                elif lang_code == "es":
                    lang_data[key] = "Información de contacto"
                elif lang_code == "pt":
                    lang_data[key] = "Informações de contato"
                else:
                    lang_data[key] = value
            elif value == "Select Transport":
                if lang_code == "ru":
                    lang_data[key] = "Выберите транспорт"
                elif lang_code == "fr":
                    lang_data[key] = "Sélectionner le transport"
                elif lang_code == "es":
                    lang_data[key] = "Seleccionar transporte"
                elif lang_code == "pt":
                    lang_data[key] = "Selecionar transporte"
                else:
                    lang_data[key] = value
            elif value == "Booking Details":
                if lang_code == "ru":
                    lang_data[key] = "Детали бронирования"
                elif lang_code == "fr":
                    lang_data[key] = "Détails de la réservation"
                elif lang_code == "es":
                    lang_data[key] = "Detalles de la reserva"
                elif lang_code == "pt":
                    lang_data[key] = "Detalhes da reserva"
                else:
                    lang_data[key] = value
            elif value == "Price Calculation":
                if lang_code == "ru":
                    lang_data[key] = "Расчет цены"
                elif lang_code == "fr":
                    lang_data[key] = "Calcul du prix"
                elif lang_code == "es":
                    lang_data[key] = "Cálculo de precio"
                elif lang_code == "pt":
                    lang_data[key] = "Cálculo de preço"
                else:
                    lang_data[key] = value
            elif value == "Child Seats":
                if lang_code == "ru":
                    lang_data[key] = "Детские кресла"
                elif lang_code == "fr":
                    lang_data[key] = "Sièges d'enfant"
                elif lang_code == "es":
                    lang_data[key] = "Sillas infantiles"
                elif lang_code == "pt":
                    lang_data[key] = "Assentos infantis"
                else:
                    lang_data[key] = value
            elif value == "Next":
                if lang_code == "ru":
                    lang_data[key] = "Далее"
                elif lang_code == "fr":
                    lang_data[key] = "Suivant"
                elif lang_code == "es":
                    lang_data[key] = "Siguiente"
                elif lang_code == "pt":
                    lang_data[key] = "Próximo"
                else:
                    lang_data[key] = value
            elif value == "Back":
                if lang_code == "ru":
                    lang_data[key] = "Назад"
                elif lang_code == "fr":
                    lang_data[key] = "Retour"
                elif lang_code == "es":
                    lang_data[key] = "Atrás"
                elif lang_code == "pt":
                    lang_data[key] = "Voltar"
                else:
                    lang_data[key] = value

# Save the updated file
with open('/workspace/tay-astra-child/languages.json', 'w', encoding='utf-8') as f:
    json.dump(data, f, ensure_ascii=False, indent=2)

print("Languages.json file updated successfully!")