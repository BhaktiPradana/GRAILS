% Step 1: Load data from an Excel file (assuming 3 columns: Input1, Input2, Output)
data_array = xlsread('datatraining.xlsx');  % Modify with your actual file name

% Step 2: Split the data into inputs (Xin) and output (Xout)
Xin = data_array(:, 1:2);  % Inputs: Screwing Depth and Screwing Torque
Xout = data_array(:, 3);   % Output: Z

% Step 3: Create the FIS structure using GridPartition method
options = genfisOptions('GridPartition');
options.NumMembershipFunctions = 3;  % Number of membership functions for inputs
options.InputMembershipFunctionType = 'trimf';  % Triangular membership function for inputs
options.OutputMembershipFunctionType = 'linear'; % Linear membership function for output

% Generate FIS (Fuzzy Inference System)
fis = genfis(Xin, Xout, options);

% Step 4: Prepare training data (concatenate Xin and Xout into one matrix)
training_data = [Xin, Xout];  % Combine inputs and outputs

% Step 5: Train the ANFIS model
[trained_fis, train_error] = anfis(training_data, fis);

% Step 6: Plot the training error to see how the training progressed
figure;
plot(train_error);
xlabel('Epoch');
ylabel('Training Error');
title('Training Error vs Epoch');

% Step 7: Make predictions using the trained model
new_input = [8.80, 0.92];  % Example input values for prediction
predicted_output = evalfis(trained_fis, new_input);

% Step 8: Display the predicted output (Z)
disp('Predicted Z:');
disp(predicted_output);
