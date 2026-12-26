
import csv
import os

import pandas as pd
import numpy as np
from skfuzzy import control as ctrl
import requests
from datetime import datetime
import json
from app.models.databases import AnfisModelStatus
from app import db

class AnfisModel:
    def __init__(self):
        self.is_prepared = False

    def initialize(self):
        """Initialize the model status, to be called explicitly."""
        self.load_model_status()

    def load_model_status(self):
        """Load model status from the database."""
        from flask import current_app
        if not current_app:
            raise RuntimeError("No application context available. Ensure you're using app.app_context().")

        status = AnfisModelStatus.get_current_status()
        if status and status.is_prepared:
            self.is_prepared = True
            self.load_parameters_from_db(status)

    def load_parameters_from_db(self, status):
        """Load model parameters from database"""
        try:
            params = json.loads(status.model_parameters)

            self.setup_model_from_parameters(params)
            self.is_prepared = True
        except Exception as e:
            print(f"Error loading model parameters: {str(e)}")
            self.is_prepared = False

    def prepare_from_api(self, data):
        """Prepare model using data from API"""
        try:
            file_timestamp = datetime.now().strftime("%Y%m%d_%H%M%S")
            file_path = os.path.join(os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..')),
                                     'app', 'files', 'apis', f'output_{file_timestamp}.csv')

            with open(file_path, mode='w', newline='', encoding='utf-8') as file:
                writer = csv.writer(file)

                if isinstance(data, list) and all(isinstance(item, list) for item in data):
                    for row in data:
                        writer.writerow(row)
                else:
                    raise ValueError("Unexpected data structure. Expected a list of lists.")

            df = pd.read_csv(file_path)

            self.prepare_model(df)
            return True
        except Exception as e:
            print(f"Error preparing model from API: {str(e)}")
            return False

    def prepare_from_excel(self, excel_path):
        """Prepare model using data from Excel file"""
        try:
            df = pd.read_excel(excel_path, sheet_name='BB screw')
            self.prepare_model(df)
            return True
        except Exception as e:
            print(f"Error preparing model from Excel: {str(e)}")
            return False

    def prepare_model(self, df):
        """Common preparation logic for both API and Excel data"""
        self.df = df
        self.setup_model()
        self.setup_inverse_model()
        self.save_model_status()
        self.is_prepared = True

    def setup_model(self):

        input_columns = [f'Z{i}' for i in range(1, 8)]
        output_columns_torque = [f'screwingtorque{i}' for i in range(1, 8)]
        output_columns_depth = [f'screwingdepth{i}' for i in range(1, 8)]

        X = self.df[input_columns]
        Y_torque = self.df[output_columns_torque]
        Y_depth = self.df[output_columns_depth]

        self.antecedents = {}
        for col in input_columns:
            self.antecedents[col] = ctrl.Antecedent(np.linspace(X[col].min(), X[col].max(), 100), col)
            self.antecedents[col].automf(3)

        self.consequents_torque = {}
        self.consequents_depth = {}

        for col in output_columns_torque:
            self.consequents_torque[col] = ctrl.Consequent(
                np.linspace(Y_torque[col].min(), Y_torque[col].max(), 100), col)
            self.consequents_torque[col].automf(3)

        for col in output_columns_depth:
            self.consequents_depth[col] = ctrl.Consequent(
                np.linspace(Y_depth[col].min(), Y_depth[col].max(), 100), col)
            self.consequents_depth[col].automf(3)

        rules = []
        for i in range(1, 8):
            rule1 = ctrl.Rule(self.antecedents[f'Z{i}']['poor'],
                              self.consequents_torque[f'screwingtorque{i}']['poor'])
            rule2 = ctrl.Rule(self.antecedents[f'Z{i}']['average'],
                              self.consequents_torque[f'screwingtorque{i}']['average'])
            rule3 = ctrl.Rule(self.antecedents[f'Z{i}']['good'],
                              self.consequents_torque[f'screwingtorque{i}']['good'])

            rule4 = ctrl.Rule(self.antecedents[f'Z{i}']['poor'],
                              self.consequents_depth[f'screwingdepth{i}']['poor'])
            rule5 = ctrl.Rule(self.antecedents[f'Z{i}']['average'],
                              self.consequents_depth[f'screwingdepth{i}']['average'])
            rule6 = ctrl.Rule(self.antecedents[f'Z{i}']['good'],
                              self.consequents_depth[f'screwingdepth{i}']['good'])

            rules.extend([rule1, rule2, rule3, rule4, rule5, rule6])

        self.system_torque = ctrl.ControlSystem(rules)
        self.system_depth = ctrl.ControlSystem(rules)

        self.sim_torque = ctrl.ControlSystemSimulation(self.system_torque)
        self.sim_depth = ctrl.ControlSystemSimulation(self.system_depth)

    def setup_inverse_model(self):

        input_columns_torque = [f'screwingtorque{i}' for i in range(1, 8)]
        input_columns_depth = [f'screwingdepth{i}' for i in range(1, 8)]
        output_columns = [f'Z{i}' for i in range(1, 8)]

        X_torque = self.df[input_columns_torque]
        X_depth = self.df[input_columns_depth]
        Y = self.df[output_columns]

        antecedents_torque = {}
        antecedents_depth = {}

        for col in input_columns_torque:
            antecedents_torque[col] = ctrl.Antecedent(np.linspace(X_torque[col].min(), X_torque[col].max(), 100), col)
            antecedents_torque[col].automf(3)

        for col in input_columns_depth:
            antecedents_depth[col] = ctrl.Antecedent(np.linspace(X_depth[col].min(), X_depth[col].max(), 100), col)
            antecedents_depth[col].automf(3)

        consequents = {}
        for col in output_columns:
            consequents[col] = ctrl.Consequent(np.linspace(Y[col].min(), Y[col].max(), 100), col)
            consequents[col].automf(3)

        rules = []
        for i in range(1, 8):
            rule1 = ctrl.Rule(antecedents_torque[f'screwingtorque{i}']['poor'], consequents[f'Z{i}']['poor'])
            rule2 = ctrl.Rule(antecedents_torque[f'screwingtorque{i}']['average'], consequents[f'Z{i}']['average'])
            rule3 = ctrl.Rule(antecedents_torque[f'screwingtorque{i}']['good'], consequents[f'Z{i}']['good'])

            rule4 = ctrl.Rule(antecedents_depth[f'screwingdepth{i}']['poor'], consequents[f'Z{i}']['poor'])
            rule5 = ctrl.Rule(antecedents_depth[f'screwingdepth{i}']['average'], consequents[f'Z{i}']['average'])
            rule6 = ctrl.Rule(antecedents_depth[f'screwingdepth{i}']['good'], consequents[f'Z{i}']['good'])

            rules.extend([rule1, rule2, rule3, rule4, rule5, rule6])

        self.z_system = ctrl.ControlSystem(rules)
        self.z_sim = ctrl.ControlSystemSimulation(self.z_system)

    def save_model_status(self):
        """Save model parameters to database"""

        params = {
            'input_ranges': {
                col: {
                    'min': float(self.df[col].min()),
                    'max': float(self.df[col].max())
                } for col in [f'Z{i}' for i in range(1, 8)]
            },
            'output_ranges': {
                'torque': {
                    col: {
                        'min': float(self.df[col].min()),
                        'max': float(self.df[col].max())
                    } for col in [f'screwingtorque{i}' for i in range(1, 8)]
                },
                'depth': {
                    col: {
                        'min': float(self.df[col].min()),
                        'max': float(self.df[col].max())
                    } for col in [f'screwingdepth{i}' for i in range(1, 8)]
                }
            }
        }

        status = AnfisModelStatus(
            is_prepared=True,
            preparation_date=datetime.now(),
            model_parameters=json.dumps(params)
        )
        db.session.add(status)
        db.session.commit()

    def predict(self, z_values):
        """Predict values with model status check"""
        if not self.is_prepared:
            raise ValueError("Model is not prepared. Please prepare the model first.")

        for i in range(1, 8):
            z_key = f'Z{i}'
            self.sim_torque.input[z_key] = z_values.get(z_key, 0)
            self.sim_depth.input[z_key] = z_values.get(z_key, 0)

        try:
            self.sim_torque.compute()
            self.sim_depth.compute()
        except ValueError as e:
            raise ValueError(f"Error computing ANFIS prediction: {str(e)}")

        predictions_torque = {
            f'screwingtorque{i}': float(self.sim_torque.output[f'screwingtorque{i}'])
            for i in range(1, 8)
        }
        predictions_depth = {
            f'screwingdepth{i}': float(self.sim_depth.output[f'screwingdepth{i}'])
            for i in range(1, 8)
        }

        return {
            'torque': predictions_torque,
            'depth': predictions_depth
        }

    def predict_inverse(self, torque_values, depth_values):
        """Predict values with model status check"""
        if not self.is_prepared:
            raise ValueError("Model is not prepared. Please prepare the model first.")

        for i in range(1, 8):
            self.z_sim.input[f'screwingtorque{i}'] = torque_values.get(f'screwingtorque{i}', 0)
            self.z_sim.input[f'screwingdepth{i}'] = depth_values.get(f'screwingdepth{i}', 0)

        try:
            self.z_sim.compute()
        except Exception as e:
            print(f"Error in prediction: {e}")
            return None

        z_predictions = {f'Z{i}': self.z_sim.output[f'Z{i}'] for i in range(1, 8)}

        return {
            'z': z_predictions,
        }

    def setup_model_from_parameters(self, params):
        """Set up the model using parameters loaded from the database"""
        try:

            self.antecedents = {}
            for col, range_data in params['input_ranges'].items():
                self.antecedents[col] = ctrl.Antecedent(
                    np.linspace(range_data['min'], range_data['max'], 100), col
                )
                self.antecedents[col].automf(3)

            self.consequents_torque = {}
            for col, range_data in params['output_ranges']['torque'].items():
                self.consequents_torque[col] = ctrl.Consequent(
                    np.linspace(range_data['min'], range_data['max'], 100), col
                )
                self.consequents_torque[col].automf(3)

            self.consequents_depth = {}
            for col, range_data in params['output_ranges']['depth'].items():
                self.consequents_depth[col] = ctrl.Consequent(
                    np.linspace(range_data['min'], range_data['max'], 100), col
                )
                self.consequents_depth[col].automf(3)

            rules = []
            for i in range(1, 8):
                rule1 = ctrl.Rule(self.antecedents[f'Z{i}']['poor'],
                                  self.consequents_torque[f'screwingtorque{i}']['poor'])
                rule2 = ctrl.Rule(self.antecedents[f'Z{i}']['average'],
                                  self.consequents_torque[f'screwingtorque{i}']['average'])
                rule3 = ctrl.Rule(self.antecedents[f'Z{i}']['good'],
                                  self.consequents_torque[f'screwingtorque{i}']['good'])

                rule4 = ctrl.Rule(self.antecedents[f'Z{i}']['poor'],
                                  self.consequents_depth[f'screwingdepth{i}']['poor'])
                rule5 = ctrl.Rule(self.antecedents[f'Z{i}']['average'],
                                  self.consequents_depth[f'screwingdepth{i}']['average'])
                rule6 = ctrl.Rule(self.antecedents[f'Z{i}']['good'],
                                  self.consequents_depth[f'screwingdepth{i}']['good'])

                rules.extend([rule1, rule2, rule3, rule4, rule5, rule6])

            self.system_torque = ctrl.ControlSystem(rules)
            self.system_depth = ctrl.ControlSystem(rules)

            self.sim_torque = ctrl.ControlSystemSimulation(self.system_torque)
            self.sim_depth = ctrl.ControlSystemSimulation(self.system_depth)

            print("Model setup from parameters complete.")

        except Exception as e:
            raise ValueError(f"Error setting up model from parameters: {str(e)}")
